<?php

namespace App\Models\Scope;

use App\Models\Table\bina_perusahaan;
use App\Models\Table\pkm_kerja_pak_kak;
use App\Models\Table\skrining_kesehatan_pasien;
use App\Models\Table\skrining_kesehatan_pekerja;
use App\Models\Table\Ukk;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use DB;
use Auth;

class Provinsi extends Model
{
    use HasFactory;
    protected $table = 'wil_provinsi';
    protected $primaryKey = 'id';
    protected $fillable = ['id'];
    public $timestamps = false;

    public function getDashboard($data_params = array())
    {
        if ($data_params['tahun'] != '') {
            $req_tahun = $data_params['tahun'];
        } else {
            $req_tahun = date('Y');
        }

        $old_data = array();
        $new_data = array();
        $all_pkm = 0;
        $all_kesja = 0;
        $all_kesjor = 0;
        $id_provinsi = $data_params['id_provinsi'];
        // $id_provinsi = 11;

        $get_data = Puskesmas::select(
            DB::raw(
                "m_puskesmas.id,
                m_puskesmas.nama_fasyankes,
                m_puskesmas.id_provinsi,
                m_puskesmas.id_kabupaten,
                d.nama,
                b.tahun,
                ifnull(b.variabel_1,0) as var1_1,
                ifnull(b.variabel_2,0) as var1_2,
                ifnull(b.variabel_3,0) as var1_3,
                ifnull(b.variabel_4,0) as var1_4,
                ifnull(b.variabel_5,0) as var1_5,
                ifnull(b.variabel_6,0) as var1_6,
                ifnull(b.variabel_7,0) as var1_7,
                ifnull(b.variabel_8,0) as var1_8,
                IF(c.variabel_1,1,0) AS var2_1,
                IF(c.variabel_2,1,0) AS var2_2,
                IF(c.variabel_3,1,0) AS var2_3,
                IF(c.variabel_4,1,0) AS var2_4,
                IF(c.variabel_5,1,0) AS var2_5,
                IF(c.variabel_6,1,0) AS var2_6,
                IF(c.variabel_7,1,0) AS var2_7,
                IF(c.variabel_8,1,0) AS var2_8"
            )
        )
            ->join('wil_kabupaten as d', 'm_puskesmas.id_kabupaten', '=', 'd.id')
            ->leftjoin('tr_entry_tahunan as b', function ($join) use ($req_tahun) {
                $join->on('m_puskesmas.id', '=', 'b.id_puskesmas')
                    ->where('b.tahun', '=', $req_tahun);
            })
            ->leftJoin(
                DB::raw("
                (SELECT
                        id_provinsi,
                        id_kabupaten,
                        id_puskesmas,
                        bulan,
                        tahun,
                        ifnull(SUM(variabel_1),0) AS variabel_1,
                        ifnull(SUM(variabel_2),0) AS variabel_2,
                        ifnull(SUM(variabel_3),0) AS variabel_3,
                        ifnull(SUM(variabel_4),0) AS variabel_4,
                        ifnull(SUM(variabel_5),0) AS variabel_5,
                        ifnull(SUM(variabel_6),0) AS variabel_6,
                        ifnull(SUM(variabel_7),0) AS variabel_7,
                        ifnull(SUM(variabel_8),0) AS variabel_8
                    FROM
                        `tr_entry_bulanan`
                    WHERE
                        `tahun` = $req_tahun
                    GROUP BY
                        id_puskesmas
                ) as c
                "),
                function ($join) use ($req_tahun) {
                    $join->on('m_puskesmas.id', '=', 'c.id_puskesmas')
                        ->where('c.tahun', '=', $req_tahun);
                }
            )
            ->where('m_puskesmas.id_provinsi', $id_provinsi)
            ->orderby('m_puskesmas.id_kabupaten', 'asc')
            ->get();

        // dd($get_data->toArray());
        if ($get_data->isNotEmpty()) {
            $data = $get_data->toArray();

            // Manipulate Data 1
            foreach ($data as $key => $val) {
                $index = $val['id_kabupaten'];

                // Manipulate Data 2
                $kesja_1 = $val['var1_1']; //Perencanaan
                $kesja_2 = $val['var1_2']; //Pengelola Program
                $kesja_3 = $val['var1_3']; //Jabfung Pembimbing Kesehatan
                $kesja_4 = $val['var1_4']; //SOP
                $kesja_5 = $val['var1_5']; //Peta Identifikasi
                $kesja_6 = $val['var1_6']; //Jalur Evakuasi
                $kesja_7 = $val['var1_7']; //Ketersediaan Apar
                $kesja_8 = $val['var2_1']; //Pelayanan Akibat Kecelakaan
                $kesja_9 = $val['var2_2']; //Deteksi Dini PM_PTM
                $kesja_10 = $val['var2_3']; //POS UKK
                $kesja_11 = $val['var2_4']; //Pendataan Perusahaan

                $kesjor_1 = $val['var1_8']; //Perencanaan
                $kesjor_2 = $val['var2_5']; //Peningkatan Fisik
                $kesjor_3 = $val['var2_6']; //Kebugaran Jasmani
                $kesjor_4 = $val['var2_7']; //Kelompok Olahraga
                $kesjor_5 = $val['var2_8']; //Kesehatan Olahraga

                $total_kesja = $kesja_1 + $kesja_2 + $kesja_3 + $kesja_4 + $kesja_5 + $kesja_6 + $kesja_7 + $kesja_8 + $kesja_9 + $kesja_10 + $kesja_11;

                if ($total_kesja == 11) {
                    $lvl_kesja = 3;
                } else {
                    $total_kesja = $kesja_1 + $kesja_2 + $kesja_4 + $kesja_5 + $kesja_6 + $kesja_7 + $kesja_8 + $kesja_9 + $kesja_10 + $kesja_11;
                    if ($total_kesja == 10) {
                        $lvl_kesja = 2;
                    } else {
                        $total_kesja = $kesja_1 + $kesja_2 + $kesja_4 + $kesja_5 + $kesja_6 + $kesja_7 + $kesja_9 + $kesja_10 + $kesja_11;
                        if ($total_kesja == 9) {
                            $lvl_kesja = 1;
                        } else {
                            $lvl_kesja = 0;
                        }
                    }
                }

                $total_kerjor = $kesjor_1 + $kesjor_2 + $kesjor_3 + $kesjor_4 + $kesjor_5;

                if ($total_kerjor == 5) {
                    $lvl_kesjor = 3;
                } else {
                    $total_kerjor = $kesjor_1 + $kesjor_2 + $kesjor_3 + $kesjor_4;
                    if ($total_kerjor == 4) {
                        $lvl_kesjor = 2;
                    } else {
                        $total_kerjor = $kesjor_1 + $kesjor_2 + $kesjor_3;
                        if ($total_kerjor == 3) {
                            $lvl_kesjor = 1;
                        } else {
                            $lvl_kesjor = 0;
                        }
                    }
                }

                // push data to new_data
                $val['lvl_kesja'] = $lvl_kesja;
                $val['lvl_kesjor'] = $lvl_kesjor;

                $old_data[$index]['list'][] = $val;
            }

            // Manipulate Data 3
            foreach ($old_data as $key => $val) {
                $count = 0;
                $count_kesja = 0;
                $count_kesjor = 0;

                // Manipulate Data 4
                foreach ($val['list'] as $keyz => $valz) {
                    $count++;
                    if ($valz['lvl_kesja'] > 0) {
                        $count_kesja++;
                    }
                    if ($valz['lvl_kesjor'] > 0) {
                        $count_kesjor++;
                    }
                }
                $old_data[$key]['nama'] = $val['list'][0]['nama'];
                $old_data[$key]['count'] = $count;
                $old_data[$key]['count_kesja'] = $count_kesja;
                $old_data[$key]['count_kesjor'] = $count_kesjor;
            }

            // for ($i=0; $i < $old_data; $i++) {
            //     # code...
            // }

            $index = 0;
            foreach ($old_data as $key => $val) {
                $all_pkm += $val['count'];
                $all_kesja += $val['count_kesja'];
                $all_kesjor += $val['count_kesjor'];

                $new_data['list'][$index]['id_kabupaten'] = $key;
                $new_data['list'][$index]['nama'] = $val['nama'];
                $new_data['list'][$index]['count'] = $val['count'];
                $new_data['list'][$index]['count_kesja'] = $val['count_kesja'];
                $new_data['list'][$index]['count_kesjor'] = $val['count_kesjor'];

                $index++;
            }
            $new_data['all_pkm']=$all_pkm;
            $new_data['all_kesja']=$all_kesja;
            $new_data['all_kesjor']=$all_kesjor;

        } else {
            $new_data[0]['list'] = [];
            $new_data[0]['count'] = 0;
            $new_data[0]['count_kesja'] = 0;
            $new_data[0]['count_kesjor'] = 0;
        }

        // dd($old_data);
        return $new_data;
    }

    public function get_DataSkrining($data_params = array())
    {
        $new_data = [];
        $provinsi_id = Auth::user()->provinsi_id;
        // $kabupaten_id = Auth::user()->kabupaten_id;

        if ($data_params['tahun'] != '') {
            $req_tahun = $data_params['tahun'];
        } else {
            $req_tahun = date('Y');
        }
        if ($data_params['bulan'] != '') {
            $req_bulan = $data_params['bulan'];
        } else {
            $req_bulan = date('m');
        }

        $req_bulan = intval($req_bulan);

        $kab_table = app(Kotkab::class)->getTable();

        $get_data = Kotkab::select(
            DB::raw(
                $kab_table . ".id, " .
                $kab_table . ".nama, b.bulan, b.tahun,
            IFNULL(SUM(b.jumlah_skrining),0) AS jumlah_skrining,
            IFNULL(SUM(b.ttbb_sangat_kurus),0) AS ttbb_sangat_kurus,
            IFNULL(SUM(b.ttbb_kurus),0) AS ttbb_kurus,
            IFNULL(SUM(b.ttbb_normal),0) AS ttbb_normal,
            IFNULL(SUM(b.ttbb_gemuk),0) AS ttbb_gemuk,
            IFNULL(SUM(b.ttbb_obesitas),0) AS ttbb_obesitas,
            IFNULL(SUM(b.tekdar_normal),0) AS tekdar_normal,
            IFNULL(SUM(b.tekdar_prehipertensi),0) AS tekdar_prehipertensi,
            IFNULL(SUM(b.tekdar_hipertensi_1),0) AS tekdar_hipertensi_1,
            IFNULL(SUM(b.tekdar_hipertensi_2),0) AS tekdar_hipertensi_2,
            IFNULL(SUM(b.tekdar_hipertensi_sistolik),0) AS tekdar_hipertensi_sistolik,
            IFNULL(SUM(b.guldar_diabetes),0) AS guldar_diabetes,
            IFNULL(SUM(b.guldar_prediabetes),0) AS guldar_prediabetes,
            IFNULL(SUM(b.guldar_normal),0) AS guldar_normal,
            IFNULL(SUM(b.kebjas),0) AS kebjas,
            IFNULL(SUM(b.kadar_kolesterol),0) AS kadar_kolesterol,
            IFNULL(SUM(b.kanker_leher),0) AS kanker_leher,
            IFNULL(SUM(b.payudara_klinis),0) AS payudara_klinis,
            IFNULL(SUM(b.ketajaman_penglihatan),0) AS ketajaman_penglihatan"
            )
        )
            ->leftjoin('tr_skrining_kesehatan_pekerja as b', function ($join) use ($req_bulan, $req_tahun) {
                $kab_table = app(Kotkab::class)->getTable();
                $join->on($kab_table . '.id', '=', 'b.id_kabupaten')
                    ->where('b.bulan', '=', $req_bulan)
                    ->where('b.tahun', '=', $req_tahun)
                    ->whereNull('b.deleted_at');
            })
            ->where($kab_table . '.provinsi_id', $provinsi_id)
            ->groupBy($kab_table . '.id')
            ->get();

        $skrining_table = app(skrining_kesehatan_pekerja::class)->getTable();

        $get_data2 = skrining_kesehatan_pekerja::select(
            DB::raw(
                $skrining_table . ".id_provinsi, " .
                $skrining_table . ".id_kabupaten, b.nama as kabupaten,SUM(" .
                $skrining_table . ".jumlah_skrining) AS jumlah_skrining, SUM(" .
                $skrining_table . ".ttbb_sangat_kurus) AS ttbb_sangat_kurus, SUM(" .
                $skrining_table . ".ttbb_kurus) AS ttbb_kurus, SUM(" .
                $skrining_table . ".ttbb_normal) AS ttbb_normal, SUM(" .
                $skrining_table . ".ttbb_gemuk) AS ttbb_gemuk, SUM(" .
                $skrining_table . ".ttbb_obesitas) AS ttbb_obesitas, SUM(" .
                $skrining_table . ".tekdar_normal) AS tekdar_normal, SUM(" .
                $skrining_table . ".tekdar_prehipertensi) AS tekdar_prehipertensi, SUM(" .
                $skrining_table . ".tekdar_hipertensi_1) AS tekdar_hipertensi_1, SUM(" .
                $skrining_table . ".tekdar_hipertensi_2) AS tekdar_hipertensi_2, SUM(" .
                $skrining_table . ".tekdar_hipertensi_sistolik) AS tekdar_hipertensi_sistolik, SUM(" .
                $skrining_table . ".guldar_diabetes) AS guldar_diabetes, SUM(" .
                $skrining_table . ".guldar_prediabetes) AS guldar_prediabetes, SUM(" .
                $skrining_table . ".guldar_normal) AS guldar_normal, SUM(" .
                $skrining_table . ".kebjas) AS kebjas, SUM(" .
                $skrining_table . ".kadar_kolesterol) AS kadar_kolesterol, SUM(" .
                $skrining_table . ".kanker_leher) AS kanker_leher, SUM(" .
                $skrining_table . ".payudara_klinis) AS payudara_klinis, SUM(" .
                $skrining_table . ".ketajaman_penglihatan) AS ketajaman_penglihatan"
            )
        )
            ->join('wil_kabupaten as b', $skrining_table . '.id_kabupaten', '=', 'b.id')
            ->where($skrining_table . '.id_provinsi', $provinsi_id)
            ->where($skrining_table . '.tahun', $req_tahun)
            ->where($skrining_table . '.bulan', $req_bulan)
            ->groupBy($skrining_table . '.id_kabupaten')
            ->get();
        // dd($get_data->toArray());


        if ($get_data->isNotEmpty()) {
            $new_data = $get_data->toArray();
        }

        return $new_data;
    }

    public function get_DataSkriningPasien($data_params = array())
    {
        $new_data = [];
        $provinsi_id = Auth::user()->provinsi_id;
        $kabupaten_id = Auth::user()->kabupaten_id;

        if ($data_params['tahun'] != '') {
            $req_tahun = $data_params['tahun'];
        } else {
            $req_tahun = date('Y');
        }
        if ($data_params['bulan'] != '') {
            $req_bulan = $data_params['bulan'];
        } else {
            $req_bulan = date('m');
        }

        $req_bulan = intval($req_bulan);

        $skrining_table = app(skrining_kesehatan_pasien::class)->getTable();

        $get_data2 = skrining_kesehatan_pasien::select(
            DB::raw(
                "b.nama,COUNT(" .
                $skrining_table . ".id) as jumlah_pasien, COUNT(distinct " .
                $skrining_table . ".nama_tempat_kerja) as jumlah_tempat_kerja,SUM(IF(" .
                $skrining_table . ".fisik = '1', 1, 0)) AS fisik1, SUM(IF( " .
                $skrining_table . ".fisik = '2', 1, 0)) AS fisik2, SUM(IF( " .
                $skrining_table . ".index_massa_tubuh = '1', 1, 0)) AS index_massa_tubuh1, SUM(IF( " .
                $skrining_table . ".index_massa_tubuh = '2', 1, 0)) AS index_massa_tubuh2, SUM(IF( " .
                $skrining_table . ".index_massa_tubuh = '3', 1, 0)) AS index_massa_tubuh3, SUM(IF( " .
                $skrining_table . ".index_massa_tubuh = '4', 1, 0)) AS index_massa_tubuh4, SUM(IF( " .
                $skrining_table . ".index_massa_tubuh = '5', 1, 0)) AS index_massa_tubuh5, SUM(IF( " .
                $skrining_table . ".lingkar_perut = '1', 1, 0)) AS lingkar_perut1, SUM(IF( " .
                $skrining_table . ".lingkar_perut = '2', 1, 0)) AS lingkar_perut2, SUM(IF( " .
                $skrining_table . ".tekanan_darah = '1', 1, 0)) AS tekanan_darah1, SUM(IF( " .
                $skrining_table . ".tekanan_darah = '2', 1, 0)) AS tekanan_darah2, SUM(IF( " .
                $skrining_table . ".tekanan_darah = '3', 1, 0)) AS tekanan_darah3, SUM(IF( " .
                $skrining_table . ".tekanan_darah = '4', 1, 0)) AS tekanan_darah4, SUM(IF( " .
                $skrining_table . ".tekanan_darah = '5', 1, 0)) AS tekanan_darah5, SUM(IF( " .
                $skrining_table . ".gula_darah = '1', 1, 0)) AS gula_darah1, SUM(IF( " .
                $skrining_table . ".gula_darah = '2', 1, 0)) AS gula_darah2, SUM(IF( " .
                $skrining_table . ".gula_darah = '3', 1, 0)) AS gula_darah3, SUM(IF( " .
                $skrining_table . ".gangguan_pendengaran = '1', 1, 0)) AS gangguan_pendengaran1, SUM(IF( " .
                $skrining_table . ".gangguan_pendengaran = '1', 1, 0)) AS gangguan_pendengaran1, SUM(IF( " .
                $skrining_table . ".gangguan_pendengaran = '2', 1, 0)) AS gangguan_pendengaran2, SUM(IF( " .
                $skrining_table . ".gangguan_penglihatan = '1', 1, 0)) AS gangguan_penglihatan1, SUM(IF( " .
                $skrining_table . ".gangguan_penglihatan = '2', 1, 0)) AS gangguan_penglihatan2, SUM(IF( " .
                $skrining_table . ".ppok_puma = '1', 1, 0)) AS ppok_puma1, SUM(IF( " .
                $skrining_table . ".ppok_puma = '2', 1, 0)) AS ppok_puma2, SUM(IF( " .
                $skrining_table . ".pemeriksaan_iva = '1', 1, 0)) AS pemeriksaan_iva1, SUM(IF( " .
                $skrining_table . ".pemeriksaan_iva = '2', 1, 0)) AS pemeriksaan_iva2, SUM(IF( " .
                $skrining_table . ".pemeriksaan_iva = '3', 1, 0)) AS pemeriksaan_iva3, SUM(IF( " .
                $skrining_table . ".pemeriksaan_sadanis = '1', 1, 0)) AS pemeriksaan_sadanis1, SUM(IF( " .
                $skrining_table . ".pemeriksaan_sadanis = '2', 1, 0)) AS pemeriksaan_sadanis2, SUM(IF( " .
                $skrining_table . ".pemeriksaan_sadanis = '3', 1, 0)) AS pemeriksaan_sadanis3, SUM(IF( " .
                $skrining_table . ".tbc = '1', 1, 0)) AS tbc1, SUM(IF( " .
                $skrining_table . ".tbc = '2', 1, 0)) AS tbc2, SUM(IF( " .
                $skrining_table . ".penegakan_diagnosa = '1', 1, 0)) AS penegakan_diagnosa1, SUM(IF( " .
                $skrining_table . ".penegakan_diagnosa = '2', 1, 0)) AS penegakan_diagnosa2, SUM(IF( " .
                $skrining_table . ".penegakan_diagnosa = '3', 1, 0)) AS penegakan_diagnosa3, SUM(IF( " .
                $skrining_table . ".kebugaran = '1', 1, 0)) AS kebugaran1, SUM(IF( " .
                $skrining_table . ".kebugaran = '2', 1, 0)) AS kebugaran2, SUM(IF( " .
                $skrining_table . ".kebugaran = '3', 1, 0)) AS kebugaran3, SUM(IF( " .
                $skrining_table . ".kebugaran = '4', 1, 0)) AS kebugaran4, SUM(IF( " .
                $skrining_table . ".kescatin = '1', 1, 0)) AS kescatin1, SUM(IF( " .
                $skrining_table . ".kescatin = '2', 1, 0)) AS kescatin2"
            )
        )
            ->join('wil_kabupaten as b', $skrining_table . '.id_kabupaten', '=', 'b.id')
            ->where($skrining_table . '.id_provinsi', $provinsi_id)
            ->where($skrining_table . '.tahun', $req_tahun)
            ->where($skrining_table . '.bulan', $req_bulan)
            ->whereNull($skrining_table . '.deleted_at')
            ->groupBy($skrining_table . '.id_kabupaten')
            ->get();

        $kab_table = app(Kotkab::class)->getTable();

        $get_data = Kotkab::select(
            DB::raw(
                $kab_table . ".nama,
            COUNT(b.id) as jumlah_pasien,
            COUNT(distinct b.nama_tempat_kerja) as jumlah_tempat_kerja,
            SUM(IF( b.fisik = '1', 1, 0)) AS fisik1,
            SUM(IF( b.fisik = '2', 1, 0)) AS fisik2,
            SUM(IF( b.index_massa_tubuh = '1', 1, 0)) AS index_massa_tubuh1,
            SUM(IF( b.index_massa_tubuh = '2', 1, 0)) AS index_massa_tubuh2,
            SUM(IF( b.index_massa_tubuh = '3', 1, 0)) AS index_massa_tubuh3,
            SUM(IF( b.index_massa_tubuh = '4', 1, 0)) AS index_massa_tubuh4,
            SUM(IF( b.index_massa_tubuh = '5', 1, 0)) AS index_massa_tubuh5,
            SUM(IF( b.lingkar_perut = '1', 1, 0)) AS lingkar_perut1,
            SUM(IF( b.lingkar_perut = '2', 1, 0)) AS lingkar_perut2,
            SUM(IF( b.tekanan_darah = '1', 1, 0)) AS tekanan_darah1,
            SUM(IF( b.tekanan_darah = '2', 1, 0)) AS tekanan_darah2,
            SUM(IF( b.tekanan_darah = '3', 1, 0)) AS tekanan_darah3,
            SUM(IF( b.tekanan_darah = '4', 1, 0)) AS tekanan_darah4,
            SUM(IF( b.tekanan_darah = '5', 1, 0)) AS tekanan_darah5,
            SUM(IF( b.gula_darah = '1', 1, 0)) AS gula_darah1,
            SUM(IF( b.gula_darah = '2', 1, 0)) AS gula_darah2,
            SUM(IF( b.gula_darah = '3', 1, 0)) AS gula_darah3,
            SUM(IF( b.gangguan_pendengaran = '1', 1, 0)) AS gangguan_pendengaran1,
            SUM(IF( b.gangguan_pendengaran = '1', 1, 0)) AS gangguan_pendengaran1,
            SUM(IF( b.gangguan_pendengaran = '2', 1, 0)) AS gangguan_pendengaran2,
            SUM(IF( b.gangguan_penglihatan = '1', 1, 0)) AS gangguan_penglihatan1,
            SUM(IF( b.gangguan_penglihatan = '2', 1, 0)) AS gangguan_penglihatan2,
            SUM(IF( b.ppok_puma = '1', 1, 0)) AS ppok_puma1,
            SUM(IF( b.ppok_puma = '2', 1, 0)) AS ppok_puma2,
            SUM(IF( b.pemeriksaan_iva = '1', 1, 0)) AS pemeriksaan_iva1,
            SUM(IF( b.pemeriksaan_iva = '2', 1, 0)) AS pemeriksaan_iva2,
            SUM(IF( b.pemeriksaan_iva = '3', 1, 0)) AS pemeriksaan_iva3,
            SUM(IF( b.pemeriksaan_sadanis = '1', 1, 0)) AS pemeriksaan_sadanis1,
            SUM(IF( b.pemeriksaan_sadanis = '2', 1, 0)) AS pemeriksaan_sadanis2,
            SUM(IF( b.pemeriksaan_sadanis = '3', 1, 0)) AS pemeriksaan_sadanis3,
            SUM(IF( b.tbc = '1', 1, 0)) AS tbc1,
            SUM(IF( b.tbc = '2', 1, 0)) AS tbc2,
            SUM(IF( b.penegakan_diagnosa = '1', 1, 0)) AS penegakan_diagnosa1,
            SUM(IF( b.penegakan_diagnosa = '2', 1, 0)) AS penegakan_diagnosa2,
            SUM(IF( b.penegakan_diagnosa = '3', 1, 0)) AS penegakan_diagnosa3,
            SUM(IF( b.kebugaran = '1', 1, 0)) AS kebugaran1,
            SUM(IF( b.kebugaran = '2', 1, 0)) AS kebugaran2,
            SUM(IF( b.kebugaran = '3', 1, 0)) AS kebugaran3,
            SUM(IF( b.kebugaran = '4', 1, 0)) AS kebugaran4,
            SUM(IF( b.kescatin = '1', 1, 0)) AS kescatin1,
            SUM(IF( b.kescatin = '2', 1, 0)) AS kescatin2"
            )
        )
            ->leftjoin('tr_skrining_kesehatan_pasien as b', function ($join) use ($req_bulan, $req_tahun) {
                $kab_table = app(Kotkab::class)->getTable();
                $join->on($kab_table . '.id', '=', 'b.id_kabupaten')
                    ->where('b.bulan', '=', $req_bulan)
                    ->where('b.tahun', '=', $req_tahun)
                    ->whereNull('b.deleted_at');
            })
            ->where($kab_table . '.provinsi_id', $provinsi_id)
            ->groupBy($kab_table . '.id')
            ->get();

        if ($get_data->isNotEmpty()) {
            $new_data = $get_data->toArray();
        }

        return $new_data;
    }

    public function get_DataPuskesmas()
    {
        $puskesmas_table = app(Puskesmas::class)->getTable();
        $id_provinsi = Auth::user()->provinsi_id;

        $get_data = Puskesmas::select(
            DB::raw(
                $puskesmas_table . ".id, " .
                $puskesmas_table . ".kode_fasyankes, " .
                $puskesmas_table . ".nama_fasyankes, " .
                $puskesmas_table . ".alamat_fasyankes, wil_prov.nama as provinsi, wil_kab.nama as kabupaten"
            )
        )
            ->leftjoin('wil_provinsi as wil_prov', $puskesmas_table . '.id_provinsi', '=', 'wil_prov.id')
            ->leftjoin('wil_kabupaten as wil_kab', $puskesmas_table . '.id_kabupaten', '=', 'wil_kab.id')
            ->whereNull($puskesmas_table . '.deleted_at')
            ->where($puskesmas_table . '.id_provinsi', $id_provinsi)
            ->orderby($puskesmas_table . '.id', 'asc')
            ->get();

        if ($get_data->isNotEmpty()) {
            $new_data = $get_data->toArray();
        }

        return $new_data;
    }

    public function get_DataUser()
    {
        $user_table = app(User::class)->getTable();
        $id_provinsi = Auth::user()->provinsi_id;

        $get_data = User::select(
            DB::raw("id,
                    Concat(first_name, ' ', last_name) AS nama,
                    email,
                    scope,
                    CASE
                        WHEN scope ='nasional' THEN '-'
                        WHEN scope ='provinsi' THEN (SELECT nama FROM wil_provinsi WHERE id = wilayah_id)
                        WHEN scope ='kotkab' THEN (SELECT nama FROM wil_kabupaten WHERE id = wilayah_id)
                        WHEN scope ='puskesmas' THEN (SELECT nama_fasyankes FROM m_puskesmas WHERE id = wilayah_id)
                        ELSE '-'
                    end AS wilayah"
            )
        )
            ->whereNull($user_table . '.deleted_at')
            ->where($user_table . '.provinsi_id', $id_provinsi)
            ->orderby($user_table . '.id', 'asc')
            ->get();

        if ($get_data->isNotEmpty()) {
            $new_data = $get_data->toArray();
        }

        return $new_data;
    }

    public function getData_RekapPAK($data_params = array(), $is_excel = false)
    {
        $provinsi_id = $data_params['provinsi_id'];
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];

        $pak_table = app(pkm_kerja_pak_kak::class)->getTable();
        $getData = pkm_kerja_pak_kak::select(
            DB::raw(
                $pak_table . ".tahun, " .
                $pak_table . ".bulan, " .
                $pak_table . ".icdx_id, b.dx_okupasi,ifnull(SUM(" .
                $pak_table . ".jumlah),0) AS jumlah, ifnull(SUM(" .
                $pak_table . ".jumlah_terduga),0) AS jumlah_terduga, ifnull(SUM(" .
                $pak_table . ".jumlah_rujuk),0) AS jumlah_rujuk"
            )
        )
            ->leftjoin('m_puskesmas as pkm', $pak_table . '.puskesmas_id', '=', 'pkm.id')
            ->leftjoin('icdx as b', $pak_table . '.icdx_id', '=', 'b.id')
            ->where('pkm.id_provinsi', $provinsi_id)
            ->where($pak_table . '.bulan', $bulan)
            ->where($pak_table . '.tahun', $tahun)
            ->where($pak_table . '.tipe', 'pak')
            ->whereNull($pak_table . '.deleted_at')
            ->groupBy($pak_table . '.icdx_id')
            ->get();

        if ($getData) {
            $is_success = true;
            $msg = 'Data Tersedia';
            $data = $getData->toArray();
        }

        $r = array('success' => $is_success, 'msg' => $msg, 'data' => $data);

        if ($is_excel) {
            return $getData;
        }

        // dd($r);
        return $r;
    }

    public function getData_RekapUKK($data_params = array())
    {
        $provinsi_id = $data_params['provinsi_id'];
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];

        // Data UKK
        $ukk_table = app(Ukk::class)->getTable();
        $getData = Ukk::select(
            DB::raw(
                $ukk_table . ".id, " .
                $ukk_table . ".nama_ukk, " .
                $ukk_table . ".kecamatan_id, b.nama AS kecamatan, " .
                $ukk_table . ".sektor_jenis_usaha AS jenis_usaha, ifnull(" .
                $ukk_table . ".jumlah_anggota,0) as jumlah_anggota, ifnull( " .
                $ukk_table . ".jumlah_kader,0) as jumlah_kader, " .
                $ukk_table . ".potensi_risiko, IF(c.id, 1, 0) AS pembinaan, c.bulan, c.tahun"
            )
        )
            ->join('wil_kecamatan as b', $ukk_table . '.kecamatan_id', '=', 'b.id')
            ->leftjoin('tr_pembinaan_ukk as c', function ($join) use ($bulan, $tahun) {
                $ukk_table = app(Ukk::class)->getTable();
                $join->on($ukk_table . '.id', '=', 'c.id_ukk')
                    // ->where('c.bulan', '=',$bulan)
                    ->where('c.tahun', '=', $tahun);
            })
            ->where($ukk_table . '.provinsi_id', $provinsi_id)
            ->whereNull($ukk_table . '.deleted_at')
            ->get();

        if ($getData) {
            $is_success = true;
            $msg = 'Data Tersedia';
            $data = $getData->toArray();
        }

        $r = array('success' => $is_success, 'msg' => $msg, 'data' => $data);

        // dd($r);
        return $r;
    }

    public function getData_RekapKerjas($data_params = array())
    {
        $provinsi_id = $data_params['provinsi_id'];
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];

        $kerjas_table = app(bina_perusahaan::class)->getTable();
        $getData = bina_perusahaan::select(
            DB::raw(
                $kerjas_table . ".id, " .
                $kerjas_table . ".nama, " .
                $kerjas_table . ".alamat, " .
                $kerjas_table . ".jenis, IF(b.id, 1, 0) AS pembinaan,b.bulan, b.tahun"
            )
        )
            ->join('m_puskesmas as pkm', $kerjas_table . '.puskesmas_id', '=', 'pkm.id')
            ->leftjoin('upaya_kesehatan_kerjas as b', function ($join) use ($bulan, $tahun) {
                $kerjas_table = app(bina_perusahaan::class)->getTable();
                $join->on($kerjas_table . '.id', '=', 'b.tipe_id')
                    ->where('b.tipe', '=', 'perusahaan')
                    // ->where('c.bulan', '=',$bulan)
                    ->where('b.tahun', '=', $tahun);
            })
            ->where('pkm.id_provinsi', $provinsi_id)
            ->whereNull($kerjas_table . '.deleted_at')
            ->get();

        if ($getData) {
            $is_success = true;
            $msg = 'Data Tersedia';
            $data = $getData->toArray();
        }

        $r = array('success' => $is_success, 'msg' => $msg, 'data' => $data);

        // dd($r);
        return $r;
    }

    public function getData_RekapFisik($data_params = array())
    {
        $provinsi_id = $data_params['provinsi_id'];
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];


        $getData = Puskesmas::select(
            DB::raw(
                "m_puskesmas.nama_fasyankes,
            pkm_olahraga_internals.tahun,
            pkm_olahraga_internals.bulan,
            ifnull(pkm_olahraga_internals.peregangan_type,'-') as peregangan_type,
            ifnull(pkm_olahraga_internals.senam_type,'-') as senam_type,
            ifnull(pkm_olahraga_internals.bugar_kurang_sekali,0) as bugar_kurang_sekali,
            ifnull(pkm_olahraga_internals.bugar_kurang,0) as bugar_kurang,
            ifnull(pkm_olahraga_internals.bugar_cukup,0) as bugar_cukup,
            ifnull(pkm_olahraga_internals.bugar_baik,0) as bugar_baik,
            ifnull(pkm_olahraga_internals.bugar_sangat_baik,0) as bugar_sangat_baik,
            ifnull(pkm_olahraga_internals.bugar_total,0) as bugar_total"
            )
        )
            ->leftjoin('pkm_olahraga_internals', function ($join) use ($bulan, $tahun) {
                $join->on('m_puskesmas.id', '=', 'pkm_olahraga_internals.puskesmas_id')
                    ->where('pkm_olahraga_internals.tahun', '=', $tahun)
                    ->where('pkm_olahraga_internals.bulan', '=', $bulan);
            })
            ->where('m_puskesmas.id_provinsi', $provinsi_id)
            ->get();

        if ($getData) {
            $is_success = true;
            $msg = 'Data Tersedia';
            $data = $getData->toArray();
        }

        $r = array('success' => $is_success, 'msg' => $msg, 'data' => $data);

        // dd($r);
        return $r;
    }

    public function getData_RekapKebjas($data_params = array())
    {
        $provinsi_id = $data_params['provinsi_id'];
        // dd($provinsi_id);
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];

        $get_data = Puskesmas::select(
            DB::raw("
            m_puskesmas.id,
            m_puskesmas.nama_fasyankes,
            m_puskesmas.id_kabupaten,
            b.tahun,
            b.bulan,
            (
                IFNULL(sekolah_bugar_sangat_kurang, 0) + IFNULL(smp_bugar_sangat_kurang, 0) + IFNULL(sma_bugar_sangat_kurang, 0)
            ) AS sekolah_jumlah_sangat_kurang,
            (
                IFNULL(sekolah_bugar_kurang, 0) + IFNULL(smp_bugar_kurang, 0) + IFNULL(sma_bugar_kurang, 0)
            ) AS sekolah_jumlah_kurang,
            (
                IFNULL(sekolah_bugar_cukup, 0) + IFNULL(smp_bugar_cukup, 0) + IFNULL(sma_bugar_cukup, 0)
            ) AS sekolah_jumlah_cukup,
            (
                IFNULL(sekolah_bugar_baik, 0) + IFNULL(smp_bugar_baik, 0) + IFNULL(sma_bugar_baik, 0)
            ) AS sekolah_jumlah_baik,
            (
                IFNULL(sekolah_bugar_sangat_baik, 0) + IFNULL(smp_bugar_sangat_baik, 0) + IFNULL(sma_bugar_sangat_baik, 0)
            ) AS sekolah_jumlah_sangat_baik,
            IFNULL(asn_jumlah_sangat_kurang,0) as asn_jumlah_sangat_kurang,
            IFNULL(asn_jumlah_kurang,0) as asn_jumlah_kurang,
            IFNULL(asn_jumlah_cukup,0) as asn_jumlah_cukup,
            IFNULL(asn_jumlah_baik,0) as asn_jumlah_baik,
            IFNULL(asn_jumlah_sangat_baik,0) as asn_jumlah_sangat_baik,
            IFNULL(haji_jumlah_sangat_kurang,0) as haji_jumlah_sangat_kurang,
            IFNULL(haji_jumlah_kurang,0) as haji_jumlah_kurang,
            IFNULL(haji_jumlah_cukup,0) as haji_jumlah_cukup,
            IFNULL(haji_jumlah_baik,0) as haji_jumlah_baik,
            IFNULL(haji_jumlah_sangat_baik,0) as haji_jumlah_sangat_baik
            "))
            ->leftjoin('pkm_olahraga_eksternals AS b', function ($join) use ($bulan, $tahun) {
                $join->on('m_puskesmas.id', '=', 'b.puskesmas_id')
                    ->where('b.tahun', '=', $tahun)
                    ->where('b.bulan', '=', $bulan)
                    ->whereNull('b.deleted_at');
            })
            ->leftjoin(
                DB::raw("(SELECT
                    puskesmas_id,
                    tahun,
                    bulan,
                    SUM(bugar_pegawai_sangat_kurang) AS asn_jumlah_sangat_kurang,
                    SUM(bugar_pegawai_kurang) AS asn_jumlah_kurang,
                    SUM(bugar_pegawai_cukup) AS asn_jumlah_cukup,
                    SUM(bugar_pegawai_baik) AS asn_jumlah_baik,
                    SUM(bugar_pegawai_sangat_baik) AS asn_jumlah_sangat_baik
                FROM
                    `pkm_pembinaan_asn`
                WHERE
                    `tahun` = $tahun AND `bulan` = $bulan AND `deleted_at` IS NULL
                GROUP BY
                    puskesmas_id
                ) as c"),
                'm_puskesmas.id', '=', 'c.puskesmas_id')
            ->leftjoin(
                DB::raw("(SELECT
                    puskesmas_id,
                    tahun,
                    bulan,
                    SUM(bugar_haji_sangat_kurang) AS haji_jumlah_sangat_kurang,
                    SUM(bugar_haji_kurang) AS haji_jumlah_kurang,
                    SUM(bugar_haji_cukup) AS haji_jumlah_cukup,
                    SUM(bugar_haji_baik) AS haji_jumlah_baik,
                    SUM(bugar_haji_sangat_baik) AS haji_jumlah_sangat_baik
                FROM
                    `pkm_pembinaan_hajis`
                WHERE
                    `tahun` = $tahun AND `bulan` = $bulan AND `deleted_at` IS NULL
                GROUP BY
                    puskesmas_id
                ) as d"),
                'm_puskesmas.id', '=', 'd.puskesmas_id')
            ->where('m_puskesmas.id_provinsi', $provinsi_id)
            ->orderBy('m_puskesmas.id', 'asc')
            ->get()->toArray();


        $r = array('success' => true, 'msg' => 'Data Tersedia', 'data' => $get_data);

        // dd($r);
        return $r;
    }

    public function getData_RekapKelga($data_params = array())
    {
        $provinsi_id = $data_params['provinsi_id'];
        // dd($provinsi_id);
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];

        $get_data = Puskesmas::select(
            DB::raw("
            m_puskesmas.id,
            m_puskesmas.nama_fasyankes,
            m_puskesmas.id_provinsi,
            b.tahun,
            b.bulan,
            IFNULL(senam_hamil_kelompok, 0) AS senam_hamil_kelompok,
            IFNULL(senam_hamil_total, 0) AS senam_hamil_total,
            IFNULL(senam_lansia_kelompok, 0) AS senam_lansia_kelompok,
            IFNULL(senam_lansia_total, 0) AS senam_lansia_total,
            IFNULL(jumlah_kelompok_bina, 0) AS jumlah_kelompok_bina,
            IFNULL(total_anggota, 0) AS total_anggota
            "))
            ->leftjoin(
                DB::raw("(SELECT
                    puskesmas_id,
                    tahun,
                    bulan,
                    SUM(
                        IFNULL(senam_hamil_kelompok, 0)
                    ) AS senam_hamil_kelompok,
                    SUM(IFNULL(senam_hamil_total, 0)) AS senam_hamil_total,
                    SUM(
                        IFNULL(senam_lansia_kelompok, 0)
                    ) AS senam_lansia_kelompok,
                    SUM(IFNULL(senam_lansia_total, 0)) AS senam_lansia_total
                FROM
                    `pkm_olahraga_eksternals`
                WHERE
                    `tahun` = $tahun AND `bulan` = $bulan AND `deleted_at` IS NULL
                GROUP BY
                    puskesmas_id
                ) as b"),
                'm_puskesmas.id', '=', 'b.puskesmas_id')
            ->leftjoin(
                DB::raw("(SELECT
                    puskesmas_id,
                    SUM(jumlah_kelompok_bina) AS jumlah_kelompok_bina,
                    SUM(total_anggota) AS total_anggota
                FROM
                    `pkm_pembinaan_masyarakats`
                WHERE
                    `tahun` = $tahun AND `bulan` = $bulan AND `deleted_at` IS NULL
                GROUP BY
                    puskesmas_id
                ) as c"),
                'm_puskesmas.id', '=', 'c.puskesmas_id')
            ->where('m_puskesmas.id_provinsi', $provinsi_id)
            ->orderBy('m_puskesmas.id', 'asc')
            ->get()->toArray();


        $r = array('success' => true, 'msg' => 'Data Tersedia', 'data' => $get_data);

        // dd($r);
        return $r;
    }

    public function getData_RekapPelKesga($data_params = array())
    {
        $provinsi_id = $data_params['provinsi_id'];
        // dd($provinsi_id);
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];

        $get_data = Puskesmas::select(
            DB::raw("
            m_puskesmas.id,
            m_puskesmas.nama_fasyankes,
            m_puskesmas.id_provinsi,
            b.tahun,
            b.bulan,
            IFNULL(cidera_olahraga, 0) AS cidera_olahraga,
            IFNULL(edukasi_bbtt, 0) AS edukasi_bbtt
            "))
            ->leftjoin('tr_pelayanan_kesorga AS b', function ($join) use ($bulan, $tahun) {
                $join->on('m_puskesmas.id', '=', 'b.puskesmas_id')
                    ->where('b.tahun', '=', $tahun)
                    ->where('b.bulan', '=', $bulan)
                    ->whereNull('b.deleted_at');
            })
            ->where('m_puskesmas.id_provinsi', $provinsi_id)
            ->orderBy('m_puskesmas.id', 'asc')
            ->get()->toArray();


        $r = array('success' => true, 'msg' => 'Data Tersedia','data'=>$get_data);
        // dd($r);
        return $r;
    }
}
