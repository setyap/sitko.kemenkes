<?php

namespace App\Models;

use App\Models\Scope\Puskesmas;
use App\Models\Table\bina_perusahaan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;

class m_utility extends Model
{
    use HasFactory;

    public function getData1($data_params = array())
    {
        $tahun = $data_params['tahun'];
        $bulan = $data_params['bulan'];

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
        );
        $new_data = array();
        $old_data = array();

        $get_data_k3 = $this->getDataK3($dash_params);
        // dd($get_data_k3);
        $getData_Ukk = $this->getDataUkk($dash_params);
        $getData_Pak = $this->getDataPak($dash_params);

        // Manipulate Data 1. Push data K3 to array
        foreach ($get_data_k3 as $key => $val) {
            $index = $val['id'];

            $old_data[$index]['id'] = $val['id'];
            $old_data[$index]['sop'] = $val['sop'];
            $old_data[$index]['peta_risiko'] = $val['peta_risiko'];
            $old_data[$index]['jalur_evakuasi'] = $val['jalur_evakuasi'];
            $old_data[$index]['ketersediaan_apar'] = $val['ketersediaan_apar'];
            $old_data[$index]['pm_ptm'] = $val['pm_ptm'];
        }

        // Manipulate Data 2. Push data UKK to array
        foreach ($getData_Ukk as $key => $val) {
            $index = $val['id'];

            $old_data[$index]['ukk'] = $val['pembinaan'];
        }

        // Manipulate Data 3. Push data PAK to array
        foreach ($getData_Pak as $key => $val) {
            $index = $val['id'];

            $old_data[$index]['pak'] = $val['pak'];
        }

        // Manipulate Data 4. Get status from K3, UKK, PAK
        foreach ($old_data as $key => $val) {
            $status = 0;
            $status_count = $val['sop'] + $val['peta_risiko'] + $val['jalur_evakuasi'] + $val['ketersediaan_apar'] + $val['pm_ptm'] + $val['ukk'] + $val['pak'];
            if ($status_count > 0) {
                $status = 1;
            }

            $old_data[$key]['status'] = $status;
        }

        // Manipulate Data 5. Count status puskesmas
        $count = 0;
        $count_status = 0;
        foreach ($old_data as $key => $val) {
            if ($val['status'] == 1) {
                $count_status++;
            }
            $count++;
        }

        $new_data['total_pkm'] = $count;
        $new_data['total_point1'] = $count_status;

        // dd($new_data);

        return $new_data;
    }

    public function getData2($data_params = array())
    {
        $tahun = $data_params['tahun'];
        $bulan = $data_params['bulan'];

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
        );
        $new_data = array();
        $old_data = array();

        $get_data_gp2sp = $this->getDataGP2SP($dash_params);

        // Manipulate Data 1. Get status from K3, GP2SP
        foreach ($get_data_gp2sp as $key => $val) {
            $index = $val['id'];

            $status = 0;
            $status_count = $val['k3'] + $val['gp2sp'];

            if ($status_count > 0) {
                $status = 1;
            }

            $old_data[$index] = $val;
            $old_data[$index]['status'] = $status;
        }

        // Manipulate Data 2. Count status puskesmas
        $count = 0;
        $count_status = 0;
        foreach ($old_data as $key => $val) {
            if ($val['status'] == 1) {
                $count_status++;
            }
            $count++;
        }

        $new_data['total_pkm'] = $count;
        $new_data['total_point2'] = $count_status;

        // dd($new_data);

        return $new_data;
    }

    public function getDataK3($data_params = array())
    {
        $req_tahun = $data_params['tahun'];
        $req_bulan = $data_params['bulan'];

        $get_data = Puskesmas::select(
            DB::raw(
                "m_puskesmas.id,
                    b.tahun,
                    IFNULL(b.variabel_4, 0) AS sop,
                    IFNULL(b.variabel_5, 0) AS peta_risiko,
                    IFNULL(b.variabel_6, 0) AS jalur_evakuasi,
                    IFNULL(b.variabel_7, 0) AS ketersediaan_apar,
                    IF(c.variabel_2, 1, 0) AS pm_ptm"
            )
        )
            ->leftjoin('tr_entry_tahunan as b', function ($join) use ($req_tahun) {
                $join->on('m_puskesmas.id', '=', 'b.id_puskesmas')
                    ->where('b.tahun', '=', $req_tahun);
            })
            ->leftJoin('tr_entry_bulanan as c', function ($join) use ($req_bulan, $req_tahun) {
                $join->on('m_puskesmas.id', '=', 'c.id_puskesmas')
                    ->where('c.tahun', '=', $req_tahun)
                    ->where('c.bulan', '=', $req_bulan);
            })
            ->get();

        $data = $get_data->toArray();
        return $data;
    }

    public function getDataUkk($data_params = array())
    {
        $req_tahun = $data_params['tahun'];
        $req_bulan = $data_params['bulan'];

        $getData = Puskesmas::select(
            DB::raw(
                "m_puskesmas.id,
            c.bulan,
            c.tahun,
            SUM(IF(c.id, 1, 0)) as pembinaan_old,
            if(SUM(IF(c.id, 1, 0))>0,1,0) AS pembinaan"
            )
        )
            ->leftjoin('ukks as b', function ($join) {
                $join->on('m_puskesmas.id', '=', 'b.puskesmas_id')
                    ->whereNull('b.deleted_at');
            })
            ->leftjoin('tr_pembinaan_ukk as c', function ($join) use ($req_tahun, $req_bulan) {
                $join->on('b.id', '=', 'c.id_ukk')
                    ->where('c.bulan', '=', $req_bulan)
                    ->where('c.tahun', '=', $req_tahun);
            })
            ->groupBy('m_puskesmas.id')
            ->get();

        $data = $getData->toArray();
        return $data;
    }

    public function getDataPak($data_params = array())
    {
        $req_tahun = $data_params['tahun'];
        $req_bulan = $data_params['bulan'];

        $getData = Puskesmas::select(
            DB::raw(
                "m_puskesmas.id,
            c.bulan,
            c.tahun,
            SUM(IF(c.id, 1, 0)) as pak_old,
            if(SUM(IF(c.id, 1, 0))>0,1,0) AS pak"
            )
        )
            ->leftjoin('pkm_kerja_eksternals as c', function ($join) use ($req_bulan, $req_tahun) {
                $join->on('m_puskesmas.id', '=', 'c.puskesmas_id')
                    ->where('c.bulan', '=', $req_bulan)
                    ->where('c.tahun', '=', $req_tahun)
                    ->where('c.tipe', '=', "'pak'");
            })
            ->groupBy('m_puskesmas.id')
            ->get();

        $data = $getData->toArray();

        return $data;
    }

    public function getDataGP2SP($data_params = array())
    {
        $req_tahun = $data_params['tahun'];
        $req_bulan = $data_params['bulan'];

        $getData = Puskesmas::select(
            DB::raw(
                "m_puskesmas.id,
                IF(SUM(IF(b.laksanakan_gp2sp,1,0))>0,1,0) AS gp2sp,
                IF(SUM(IF(c.id,1,0))>0,1,0) AS k3"
            )
        )
            ->leftjoin('bina_kerjas as b', function ($join) {
                $join->on('m_puskesmas.id', '=', 'b.puskesmas_id')
                    ->whereNull('b.deleted_at');
            })
            ->leftjoin('upaya_kesehatan_kerjas as c', function ($join) use ($req_bulan, $req_tahun) {
                $join->on('m_puskesmas.id', '=', 'c.puskesmas_id')
                    ->where('c.tipe', '=', "'perusahaan'")
                    ->where('c.bulan', '=', $req_bulan)
                    ->where('c.tahun', '=', $req_tahun);
            })
            ->groupBy('m_puskesmas.id')
            ->get();

        $data = $getData->toArray();
        return $data;
    }
}