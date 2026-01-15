<?php

namespace App\Models\Scope;

use App\Models\Table\bina_perusahaan;
use App\Models\Table\data_dukung;
use Illuminate\Http\Request;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Table\tb_dashboard_kesja;
use App\Models\Table\tb_dashboard_kesjaor;
use App\Models\Table\tb_reff_dashboard_kesja;
use App\Models\Table\Ukk;
use App\Models\Table\pkm_kerja_pak_kak;
use App\Models\Table\icdx;
use App\Models\Table\pelayanan_kesorga;
use App\Models\Table\pembinaan_asn;
use App\Models\Table\pembinaan_haji;
use App\Models\Table\pembinaan_masyarakat;
use App\Models\Table\tr_entry_bulanan;
use App\Models\Table\tr_entry_tahunan;
use App\Models\Table\tr_entry_tahunan_dtl;
use App\Models\Table\pembinaan_upaya_kesja;
use App\Models\Table\pembinaan_upaya_kesja_detail;
use App\Models\Table\pkm_olahraga_eksternals;
use App\Models\Table\pkm_olahraga_internals;
use App\Models\Table\pkm_pembinaan_kesjaor;
use App\Models\Table\pkm_pembinaan_masyarakat;
use App\Models\Table\skrining_kesehatan_pasien;
use App\Models\Table\tr_pembinaan_ukk;
use DB;
use Auth;

class Puskesmas extends Model
{
    // use HasFactory;
    protected $table = 'm_puskesmas';
    protected $primaryKey = 'id';
    protected $fillable = ['id'];

    public function getDashboard($data_params = array())
    {
        $scope = Auth::user()->scope;

        if ($data_params['tahun'] != '') {
            $req_tahun = $data_params['tahun'];
        } else {
            $req_tahun = date('Y');
        }

        if ($data_params['bulan'] != '') {
            $req_month = $data_params['bulan'];
        } else {
            $req_month = date('n');
        }

        $new_data = array();
        $id_puskesmas = $data_params['puskesmas_id'];

        $txt_kesja_level = "Belum Memenuhi";
        $txt_kesjaor_level = "Belum Memenuhi";

        // Kesja
        $kesja_perencanaan = 'Tidak';
        $kesja_pengelola_program = 'Tidak';
        $kesja_jabfung = 'Tidak';
        $kesja_sop = 'Tidak';
        $kesja_peta_identifikasi = 'Tidak';
        $kesja_jalur_tanda_evakuasi = 'Tidak';
        $kesja_ketersediaan_apar = 'Tidak';

        $kesja_pelayanan_penyakit_akibat_kerja = 'Tidak';
        $kesja_deteksi_dini_penyakit = 'Tidak';
        $kesja_pembentukan_ukk = 'Tidak';
        $kesja_pembinaan_ukk = 'Tidak';
        $kesja_pendataan_perusahaan = 'Tidak';
        $kesja_pembinaan_perusahaan = 'Tidak';

        // Kesjaor
        $kesjaor_perencanaan = 'Tidak';
        $kesjaor_kegiatan_peningkatan_fisik = 'Tidak';
        $kesjaor_pembinaan_kebugaran_jasmani = 'Tidak';
        $kesjaor_pembinaan_kelompok_olahraga = 'Tidak';
        $kesjaor_pelayanan_kesehatan_olahraga = 'Tidak';

        $kesja = tb_dashboard_kesja::where('puskesmas_id', $id_puskesmas)
            ->where('tahun', $req_tahun)
            ->where('bulan', $req_month)
            ->where('scope', $scope)
            ->first();

        $kesjaor = tb_dashboard_kesjaor::where('puskesmas_id', $id_puskesmas)
            ->where('tahun', $req_tahun)
            ->where('bulan', $req_month)
            ->where('scope', $scope)
            ->first();

        if ($kesja) {
            if ($kesja->level != 0) {
                $txt_kesja_level = "Level " . $kesja->level;
            }

            $kesja_perencanaan = ($kesja->pkm_indikator_1 == 1 ? 'Ada' : 'Tidak');
            $kesja_pengelola_program = ($kesja->pkm_indikator_2 == 1 ? 'Ada' : 'Tidak');
            $kesja_jabfung = ($kesja->pkm_indikator_3 == 1 ? 'Ada' : 'Tidak');
            $kesja_sop = ($kesja->pkm_indikator_4 == 1 ? 'Ada' : 'Tidak');
            $kesja_peta_identifikasi = ($kesja->pkm_indikator_5 == 1 ? 'Ada' : 'Tidak');
            $kesja_jalur_tanda_evakuasi = ($kesja->pkm_indikator_6 == 1 ? 'Ada' : 'Tidak');
            $kesja_ketersediaan_apar = ($kesja->pkm_indikator_7 == 1 ? 'Ada' : 'Tidak');

            $kesja_pelayanan_penyakit_akibat_kerja = ($kesja->pkm_indikator_8 == 1 ? 'Ada' : 'Tidak');
            $kesja_deteksi_dini_penyakit = ($kesja->pkm_indikator_9 == 1 ? 'Ada' : 'Tidak');
            $kesja_pembentukan_ukk = ($kesja->pkm_indikator_10 == 1 ? 'Ada' : 'Tidak');
            $kesja_pembinaan_ukk = ($kesja->pkm_indikator_11 == 1 ? 'Ada' : 'Tidak');
            $kesja_pendataan_perusahaan = ($kesja->pkm_indikator_12 == 1 ? 'Ada' : 'Tidak');
            $kesja_pembinaan_perusahaan = ($kesja->pkm_indikator_13 == 1 ? 'Ada' : 'Tidak');
        }

        if ($kesjaor) {
            if ($kesjaor->level != 0) {
                $txt_kesjaor_level = "Level " . $kesjaor->level;
            }

            $kesjaor_perencanaan = ($kesjaor->pkm_indikator_1 == 1 ? 'Ada' : 'Tidak');
            $kesjaor_kegiatan_peningkatan_fisik = ($kesjaor->pkm_indikator_2 == 1 ? 'Ada' : 'Tidak');
            $kesjaor_pembinaan_kebugaran_jasmani = ($kesjaor->pkm_indikator_3 == 1 ? 'Ada' : 'Tidak');
            $kesjaor_pembinaan_kelompok_olahraga = ($kesjaor->pkm_indikator_4 == 1 ? 'Ada' : 'Tidak');
            $kesjaor_pelayanan_kesehatan_olahraga = ($kesjaor->pkm_indikator_5 == 1 ? 'Ada' : 'Tidak');
        }


        // Kesja
        $new_data['kesja']['perencanaan'] = $kesja_perencanaan;
        $new_data['kesja']['pengelola_program'] = $kesja_pengelola_program;
        $new_data['kesja']['jabfung'] = $kesja_jabfung;
        $new_data['kesja']['sop'] = $kesja_sop;
        $new_data['kesja']['peta_identifikasi'] = $kesja_peta_identifikasi;
        $new_data['kesja']['jalur_tanda_evakuasi'] = $kesja_jalur_tanda_evakuasi;
        $new_data['kesja']['ketersediaan_apar'] = $kesja_ketersediaan_apar;
        $new_data['kesja']['pelayanan_penyakit_akibat_kerja'] = $kesja_pelayanan_penyakit_akibat_kerja;
        $new_data['kesja']['deteksi_dini_penyakit'] = $kesja_deteksi_dini_penyakit;
        $new_data['kesja']['pembentukan_ukk'] = $kesja_pembentukan_ukk;
        $new_data['kesja']['pembinaan_ukk'] = $kesja_pembinaan_ukk;
        $new_data['kesja']['pendataan_perusahaan'] = $kesja_pendataan_perusahaan;
        $new_data['kesja']['pembinaan_perusahaan'] = $kesja_pembinaan_perusahaan;

        $new_data['kesja']['level'] = $txt_kesja_level;

        // Kesjaor
        $new_data['kesjaor']['perencanaan'] = $kesjaor_perencanaan;
        $new_data['kesjaor']['kegiatan_peningkatan_fisik'] = $kesjaor_kegiatan_peningkatan_fisik;
        $new_data['kesjaor']['pembinaan_kebugaran_jasmani'] = $kesjaor_pembinaan_kebugaran_jasmani;
        $new_data['kesjaor']['pembinaan_kelompok_olahraga'] = $kesjaor_pembinaan_kelompok_olahraga;
        $new_data['kesjaor']['pelayanan_kesehatan_olahraga'] = $kesjaor_pelayanan_kesehatan_olahraga;

        $new_data['kesjor']['level'] = $txt_kesjaor_level;

        return $new_data;
    }

    public function getDashboardPKM($data_params = array())
    {
        // Get data Dashboard Puskesmas

        $scope = Auth::user()->scope;

        if ($data_params['tahun'] != '') {
            $req_tahun = $data_params['tahun'];
        } else {
            $req_tahun = date('Y');
        }

        if ($data_params['bulan'] != '') {
            $req_month = $data_params['bulan'];
        } else {
            $req_month = date('n');
        }

        $new_data = array();
        $id_puskesmas = $data_params['puskesmas_id'];

        $txt_kesja_level = "Belum Memenuhi";
        $txt_kesjaor_level = "Belum Memenuhi";


        /* -------------------------------- LEVELING -------------------------------- */
        // Normal Variable
        // Kesja
        $kesja_perencanaan = 0;
        $kesja_pengelola_program = 0;
        $kesja_jabfung = 0;
        $kesja_sop = 0;
        $kesja_peta_identifikasi = 0;
        $kesja_jalur_tanda_evakuasi = 0;
        $kesja_ketersediaan_apar = 0;

        $kesja_pelayanan_penyakit_akibat_kerja = 0;
        $kesja_deteksi_dini_penyakit = 0;
        $kesja_pembentukan_ukk = 0;
        // $kesja_pembinaan_ukk = 0;
        $kesja_pendataan_perusahaan = 0;
        // $kesja_pembinaan_perusahaan = 0;

        // Kesjaor
        $kesjaor_perencanaan = 0;
        $kesjaor_kegiatan_peningkatan_fisik = 0;
        $kesjaor_pembinaan_kebugaran_jasmani = 0;
        $kesjaor_pembinaan_kelompok_olahraga = 0;
        $kesjaor_pelayanan_kesehatan_olahraga = 0;

        // Condition Variable
        // Kesja
        $is_kesja_perencanaan = 0;
        $is_kesja_pengelola_program = 0;
        $is_kesja_jabfung = 0;
        $is_kesja_sop = 0;
        $is_kesja_peta_identifikasi = 0;
        $is_kesja_jalur_tanda_evakuasi = 0;
        $is_kesja_ketersediaan_apar = 0;

        $is_kesja_pelayanan_penyakit_akibat_kerja = 0;
        $is_kesja_deteksi_dini_penyakit = 0;
        $is_kesja_pembentukan_ukk = 0;
        // $is_kesja_pembinaan_ukk = 0;
        $is_kesja_pendataan_perusahaan = 0;
        // $is_kesja_pembinaan_perusahaan = 0;

        // Kesjaor
        $is_kesjaor_perencanaan = 0;
        $is_kesjaor_kegiatan_peningkatan_fisik = 0;
        $is_kesjaor_pembinaan_kebugaran_jasmani = 0;
        $is_kesjaor_pembinaan_kelompok_olahraga = 0;
        $is_kesjaor_pelayanan_kesehatan_olahraga = 0;


        $total_kesja = 0;
        $total_kesjor = 0;

        $level_kesja = 0;
        $level_kesjor = 0;

        $getData_tahunan = tr_entry_tahunan::select(DB::raw("id_provinsi, id_kabupaten, id_puskesmas, tahun, variabel_1, variabel_2, variabel_3, variabel_4, variabel_5, variabel_6, variabel_7, variabel_8"))
            ->where('id_puskesmas', $id_puskesmas)
            ->where('tahun', $req_tahun)
            ->first();

        $getData_bulanan = tr_entry_bulanan::select(DB::raw("id_provinsi, id_kabupaten, id_puskesmas, bulan, tahun, IFNULL(SUM(variabel_1), 0) as variabel_1, IFNULL(SUM(variabel_2), 0) as variabel_2, IFNULL(SUM(variabel_3), 0) as variabel_3, IFNULL(SUM(variabel_4), 0) as variabel_4, IFNULL(SUM(variabel_5), 0) as variabel_5, IFNULL(SUM(variabel_6), 0) as variabel_6, IFNULL(SUM(variabel_7), 0) as variabel_7, IFNULL(SUM(variabel_8), 0) as variabel_8"))
            ->where('id_puskesmas', $id_puskesmas)
            ->where('tahun', $req_tahun)
            // ->where('bulan', $req_month)
            ->first();

        if ($getData_tahunan) {
            $data_tahun = $getData_tahunan;

            $kesja_perencanaan = $data_tahun->variabel_1 ?? 0;
            $kesja_pengelola_program = $data_tahun->variabel_2 ?? 0;
            $kesja_jabfung = $data_tahun->variabel_3 ?? 0;
            $kesja_sop = $data_tahun->variabel_4 ?? 0;
            $kesja_peta_identifikasi = $data_tahun->variabel_5 ?? 0;
            $kesja_jalur_tanda_evakuasi = $data_tahun->variabel_6 ?? 0;
            $kesja_ketersediaan_apar = $data_tahun->variabel_7 ?? 0;

            $kesjaor_perencanaan = $data_tahun->variabel_8 ?? 0;

            // Condition Check
            $is_kesja_perencanaan = ($kesja_perencanaan == 1 ? 1 : 0);
            $is_kesja_pengelola_program = ($kesja_pengelola_program == 1 ? 1 : 0);
            $is_kesja_jabfung = ($kesja_jabfung == 1 ? 1 : 0);
            $is_kesja_sop = ($kesja_sop == 1 ? 1 : 0);
            $is_kesja_peta_identifikasi = ($kesja_peta_identifikasi == 1 ? 1 : 0);
            $is_kesja_jalur_tanda_evakuasi = ($kesja_jalur_tanda_evakuasi == 1 ? 1 : 0);
            $is_kesja_ketersediaan_apar = ($kesja_ketersediaan_apar == 1 ? 1 : 0);
            $is_kesjaor_perencanaan = ($kesjaor_perencanaan == 1 ? 1 : 0);
        }

        if ($getData_bulanan) {
            $data_bulan = $getData_bulanan;

            $kesja_pelayanan_penyakit_akibat_kerja = $data_bulan->variabel_1 ?? 0;
            $kesja_deteksi_dini_penyakit = $data_bulan->variabel_2 ?? 0;
            $kesja_pembentukan_ukk = $data_bulan->variabel_3 ?? 0;
            $kesja_pendataan_perusahaan = $data_bulan->variabel_4 ?? 0;

            $kesjaor_kegiatan_peningkatan_fisik = $data_bulan->variabel_5 ?? 0;
            $kesjaor_pembinaan_kebugaran_jasmani = $data_bulan->variabel_6 ?? 0;
            $kesjaor_pembinaan_kelompok_olahraga = $data_bulan->variabel_7 ?? 0;
            $kesjaor_pelayanan_kesehatan_olahraga = $data_bulan->variabel_8 ?? 0;

            // Condition Check
            $is_kesja_pelayanan_penyakit_akibat_kerja = ($kesja_pelayanan_penyakit_akibat_kerja > 0 ? 1 : 0);
            $is_kesja_deteksi_dini_penyakit = ($kesja_deteksi_dini_penyakit > 0 ? 1 : 0);
            $is_kesja_pembentukan_ukk = ($kesja_pembentukan_ukk > 0 ? 1 : 0);
            $is_kesja_pendataan_perusahaan = ($kesja_pendataan_perusahaan > 0 ? 1 : 0);

            $is_kesjaor_kegiatan_peningkatan_fisik = ($kesjaor_kegiatan_peningkatan_fisik > 0 ? 1 : 0);
            $is_kesjaor_pembinaan_kebugaran_jasmani = ($kesjaor_pembinaan_kebugaran_jasmani > 0 ? 1 : 0);
            $is_kesjaor_pembinaan_kelompok_olahraga = ($kesjaor_pembinaan_kelompok_olahraga > 0 ? 1 : 0);
            $is_kesjaor_pelayanan_kesehatan_olahraga = ($kesjaor_pelayanan_kesehatan_olahraga > 0 ? 1 : 0);
        }

        // Manipulate Data 1
        // Sum all indikator with some conditions

        // Kesja
        $total_kesja = $is_kesja_perencanaan + $is_kesja_pengelola_program + $is_kesja_jabfung + $is_kesja_sop + $is_kesja_peta_identifikasi + $is_kesja_jalur_tanda_evakuasi + $is_kesja_ketersediaan_apar + $is_kesja_pelayanan_penyakit_akibat_kerja + $is_kesja_deteksi_dini_penyakit + $is_kesja_pembentukan_ukk + $is_kesja_pendataan_perusahaan;

        if ($total_kesja == 11) {
            $level_kesja = 3;
        } else {
            $total_kesja = $is_kesja_perencanaan + $is_kesja_pengelola_program + $is_kesja_sop + $is_kesja_peta_identifikasi + $is_kesja_jalur_tanda_evakuasi + $is_kesja_ketersediaan_apar + $is_kesja_pelayanan_penyakit_akibat_kerja + $is_kesja_deteksi_dini_penyakit + $is_kesja_pembentukan_ukk + $is_kesja_pendataan_perusahaan;
            if ($total_kesja == 10) {
                $level_kesja = 2;
            } else {
                $total_kesja = $is_kesja_perencanaan + $is_kesja_pengelola_program + $is_kesja_sop + $is_kesja_peta_identifikasi + $is_kesja_jalur_tanda_evakuasi + $is_kesja_ketersediaan_apar + $is_kesja_deteksi_dini_penyakit + $is_kesja_pembentukan_ukk + $is_kesja_pendataan_perusahaan;
                if ($total_kesja == 9) {
                    $level_kesja = 1;
                } else {
                    $level_kesja = 0;
                }
            }
        }

        // Kesjaor
        $total_kesjor = $is_kesjaor_perencanaan + $is_kesjaor_kegiatan_peningkatan_fisik + $is_kesjaor_pembinaan_kebugaran_jasmani + $is_kesjaor_pembinaan_kelompok_olahraga + $is_kesjaor_pelayanan_kesehatan_olahraga;
        if ($total_kesjor == 5) {
            $level_kesjor = 3;
        } else {
            $total_kesjor = $is_kesjaor_perencanaan + $is_kesjaor_kegiatan_peningkatan_fisik + $is_kesjaor_pembinaan_kebugaran_jasmani + $is_kesjaor_pembinaan_kelompok_olahraga;
            if ($total_kesjor == 4) {
                $level_kesjor = 2;
            } else {
                $total_kesjor = $is_kesjaor_perencanaan + $is_kesjaor_kegiatan_peningkatan_fisik + $is_kesjaor_pembinaan_kebugaran_jasmani;
                if ($total_kesjor == 3) {
                    $level_kesjor = 1;
                } else {
                    $level_kesjor = 0;
                }
            }
        }


        // dd($total_kesja);
        // dd($total_kesjor);

        if ($level_kesja != 0) {
            $txt_kesja_level = "Level " . $level_kesja;
        }

        if ($level_kesjor != 0) {
            $txt_kesjaor_level = "Level " . $level_kesjor;
        }


        // Kesja
        $new_data['kesja']['level_txt'] = $txt_kesja_level;
        $new_data['kesja']['level_int'] = $level_kesja;

        // Kesjaor
        $new_data['kesjor']['level_txt'] = $txt_kesjaor_level;
        $new_data['kesjor']['level_int'] = $level_kesjor;

        return $new_data;
    }

    public function getDashboardPKM_ukk($data_params = array(), $is_datatable = false)
    {
        // Get data Dashboard Puskesmas

        $new_data = array();

        if ($data_params['tahun'] != '') {
            $req_tahun = $data_params['tahun'];
        } else {
            $req_tahun = date('Y');
        }

        // if ($data_params['bulan'] != '') {
        //     $req_month = $data_params['bulan'];
        // } else {
        //     $req_month = date('n');
        // }

        $new_data = array(
            'list' => [],
            'count' => 0
        );
        $id_puskesmas = $data_params['puskesmas_id'];

        $ukk_table = app(Ukk::class)->getTable();

        // dd($ukk_table);

        $getData_Ukk = Ukk::select(DB::raw(
            $ukk_table . ".id, " .
            $ukk_table . ".puskesmas_id, " .
            $ukk_table . ".provinsi_id, " .
            $ukk_table . ".kabupaten_id, " .
            $ukk_table . ".kecamatan_id, wil_prov.nama AS 'nm_prov', wil_kab.nama AS 'nm_kab', wil_kec.nama AS 'nm_kec', m_pkm.nama_fasyankes as 'nm_pkm', " .
            $ukk_table . ".nama_ukk, " .
            $ukk_table . ".nama_penjab AS 'nm_penanggungjawab' "
        )
        )
            ->join('wil_provinsi as wil_prov', $ukk_table . '.provinsi_id', '=', 'wil_prov.id')
            ->join('wil_kabupaten as wil_kab', $ukk_table . '.kabupaten_id', '=', 'wil_kab.id')
            ->join('wil_kecamatan as wil_kec', $ukk_table . '.kecamatan_id', '=', 'wil_kec.id')
            ->join('m_puskesmas as m_pkm', $ukk_table . '.puskesmas_id', '=', 'm_pkm.id')
            ->where($ukk_table . '.puskesmas_id', $id_puskesmas)
            ->whereYear($ukk_table . '.created_at', $req_tahun)
            // ->take(10)
            ->get();

        if ($getData_Ukk->isNotEmpty()) {
            $data = $getData_Ukk->toArray();
            $data_count = $getData_Ukk->count();

            foreach ($data as $key => $val) {
                $new_data['list'][] = (object) $val;
            }
            $new_data['count'] = $data_count;
        }

        if ($is_datatable) {
            return $new_data['list'];
        }

        return $new_data;
    }

    public function getDashboardPKM_pak($data_params = array())
    {
        // Get data Dashboard Puskesmas PAK

        $new_data = array();

        if ($data_params['tahun'] != '') {
            $req_tahun = $data_params['tahun'];
        } else {
            $req_tahun = date('Y');
        }

        // if ($data_params['bulan'] != '') {
        //     $req_month = $data_params['bulan'];
        // } else {
        //     $req_month = date('n');
        // }

        $new_data = array(
            "jumlah_pak_layan" => [],
            "jumlah_pak_terduga" => [],
            "jumlah_pak_rujuk" => [],
        );
        $id_puskesmas = $data_params['puskesmas_id'];

        $tbl = app(pkm_kerja_pak_kak::class)->getTable();

        // dd($tbl);

        // Jumlah Pelayanan Penyakit Akibat Kerja
        $getData_pak_1 = pkm_kerja_pak_kak::select(DB::raw($tbl . ".puskesmas_id, " . $tbl . ".tahun, " . $tbl . ".bulan, " . $tbl . ".icdx_id, " . $tbl . ".tipe, b.jenis_pak, ifnull(sum( " . $tbl . ".jumlah ), 0) AS jumlah"))
            ->join('icdx as b', $tbl . '.icdx_id', '=', 'b.id')
            ->where($tbl . '.puskesmas_id', $id_puskesmas)
            ->where($tbl . '.tahun', $req_tahun)
            ->groupBy($tbl . '.icdx_id')
            ->orderByDesc("jumlah")
            ->take(10)
            ->get();

        // Jumlah Terduga Penyakit Akibat Kerja
        $getData_pak_2 = pkm_kerja_pak_kak::select(DB::raw($tbl . ".puskesmas_id, " . $tbl . ".tahun, " . $tbl . ".bulan, " . $tbl . ".icdx_id, " . $tbl . ".tipe, b.jenis_pak, ifnull(sum( " . $tbl . ".jumlah_terduga ), 0) AS jumlah"))
            ->join('icdx as b', $tbl . '.icdx_id', '=', 'b.id')
            ->where($tbl . '.puskesmas_id', $id_puskesmas)
            ->where($tbl . '.tahun', $req_tahun)
            ->groupBy($tbl . '.icdx_id')
            ->orderByDesc("jumlah")
            ->take(10)
            ->get();

        // Jumlah Pelayanan Rujuk Penyakit Akibat Kerja
        $getData_pak_3 = pkm_kerja_pak_kak::select(DB::raw($tbl . ".puskesmas_id, " . $tbl . ".tahun, " . $tbl . ".bulan, " . $tbl . ".icdx_id, " . $tbl . ".tipe, b.jenis_pak, ifnull(sum( " . $tbl . ".jumlah_rujuk ), 0) AS jumlah"))
            ->join('icdx as b', $tbl . '.icdx_id', '=', 'b.id')
            ->where($tbl . '.puskesmas_id', $id_puskesmas)
            ->where($tbl . '.tahun', $req_tahun)
            ->groupBy($tbl . '.icdx_id')
            ->orderByDesc("jumlah")
            ->take(10)
            ->get();

        if ($getData_pak_1->isNotEmpty()) {
            $data = $getData_pak_1->toArray();

            foreach ($data as $key => $val) {
                $new_data["jumlah_pak_layan"][] = $val;
            }
        }

        if ($getData_pak_2->isNotEmpty()) {
            $data = $getData_pak_2->toArray();

            foreach ($data as $key => $val) {
                $new_data["jumlah_pak_terduga"][] = $val;
            }
        }

        if ($getData_pak_3->isNotEmpty()) {
            $data = $getData_pak_3->toArray();

            foreach ($data as $key => $val) {
                $new_data["jumlah_pak_rujuk"][] = $val;
            }
        }


        return $new_data;
    }

    public function getDashboardPKM_grafik_ukk($data_params = array())
    {
        // Get data grafik pos ukk Dashboard Puskesmas

        if ($data_params['tahun'] != '') {
            $req_tahun = $data_params['tahun'];
        } else {
            $req_tahun = date('Y');
        }

        // if ($data_params['bulan'] != '') {
        //     $req_month = $data_params['bulan'];
        // } else {
        //     $req_month = date('n');
        // }

        $id_puskesmas = $data_params['puskesmas_id'];

        // dd($ukk_table);
        $jml_numerator = 0;
        $jml_denumerator = 0;
        $persentase = 0;

        // create_by Faisal
        // $getData_jml_Ukk = Ukk::select(DB::raw("puskesmas_id, count(id) as jumlah"))
        //     ->where('puskesmas_id', $id_puskesmas)
        //     ->whereYear('created_at', $req_tahun)
        //     ->whereNull('deleted_at')
        //     ->first();

        // $getData_jml_bina_Ukk = Ukk::select(DB::raw("puskesmas_id, count(id) as jumlah"))
        //     ->where('puskesmas_id', $id_puskesmas)
        //     ->where('aktivitas_ukk', 'Ya')
        //     ->whereYear('created_at', $req_tahun)
        //     ->whereNull('deleted_at')
        //     ->first();

        // create_by  Putra
        $getData_jml_Ukk = Ukk::select(DB::raw("puskesmas_id, count(id) as jumlah"))
            ->where('puskesmas_id', $id_puskesmas)
            // ->whereYear('created_at', $req_tahun)
            ->whereNull('deleted_at')
            ->first();

        $ukk_table = app(Ukk::class)->getTable();

        $getData_jml_bina_Ukk = Ukk::select(DB::raw($ukk_table . ".puskesmas_id, COUNT(c.id) as jumlah"))
            ->join('tr_pembinaan_ukk as c', function ($join) use ($req_tahun) {
                $ukk_table = app(Ukk::class)->getTable();
                $join->on($ukk_table . '.id', '=', 'c.id_ukk')
                    ->where('c.tahun', '=', $req_tahun);
            })
            ->where($ukk_table . '.puskesmas_id', $id_puskesmas)
            ->whereNull($ukk_table . '.deleted_at')
            ->first();

        if ($getData_jml_Ukk) {
            // denomerator
            $jml_denumerator = $getData_jml_Ukk->jumlah;
        }

        if ($getData_jml_bina_Ukk) {
            // numerator
            $jml_numerator = $getData_jml_bina_Ukk->jumlah;
        }

        if ($jml_numerator != 0 && $jml_denumerator != 0) {
            @$persentase = ($jml_numerator / $jml_denumerator) * 100;
        }

        $persentase = round($persentase, 2);

        return [
            'numerator' => $jml_numerator,
            'denomerator' => $jml_denumerator,
            'persen' => $persentase,
        ];
    }

    public function getDashboardPKM_grafik_usaha($data_params = array())
    {
        // Get data grafik usaha Dashboard Puskesmas

        if ($data_params['tahun'] != '') {
            $req_tahun = $data_params['tahun'];
        } else {
            $req_tahun = date('Y');
        }

        // if ($data_params['bulan'] != '') {
        //     $req_month = $data_params['bulan'];
        // } else {
        //     $req_month = date('n');
        // }

        $id_puskesmas = $data_params['puskesmas_id'];

        // dd($ukk_table);
        $jml_numerator = 0;
        $jml_denumerator = 0;
        $persentase = 0;

        $getData_jml_usaha = pembinaan_upaya_kesja::select(DB::raw("puskesmas_id, count(id) as jumlah"))
            ->where('puskesmas_id', $id_puskesmas)
            // ->whereYear('created_at', $req_tahun)
            ->whereNull('deleted_at')
            ->first();

        // $getData_jml_bina_usaha = pembinaan_upaya_kesja_detail::select(DB::raw("puskesmas_id, count(id) as jumlah"))
        //     ->where('puskesmas_id', $id_puskesmas)
        //     ->where('tipe', 'perusahaan')
        //     ->where(function ($query) {
        //         $query->where("pelaksanaan5r", 1)
        //             ->orWhere("pengetahuan_kesehatan", 1)
        //             ->orWhere("kespro", 1)
        //             ->orWhere("ruang_asi", 1)
        //             ->orWhere("peregangan", 1)
        //             ->orWhere("periksa_bugar", 1)
        //             ->orWhere("olahraga", 1)
        //             ->orWhere("periksa_berkala", 1)
        //             ->orWhere("k3", 1)
        //             ->orWhere("cegah_ptm", 1)
        //             ->orWhere("kesling", 1)
        //             ->orWhere("perilaku_sehat", 1)
        //             ->orWhere("gizi_pekerja", 1)
        //             ->orWhere("identifikasi_bahaya", 1)
        //             ->orWhere("cegah_pm", 1)
        //             ->orWhere("penyediaan_apd", 1)
        //             ->orWhere("dll", 1);
        //     })
        //     ->whereYear('created_at', $req_tahun)
        //     ->whereNull('deleted_at')
        //     ->first();

        // Update_by Putra
        $getData_jml_bina_usaha = pembinaan_upaya_kesja_detail::select(DB::raw("puskesmas_id, count(id) as jumlah"))
            ->where('puskesmas_id', $id_puskesmas)
            ->where('tipe', 'perusahaan')
            // ->whereYear('created_at', $req_tahun)
            ->where('tahun', $req_tahun)
            ->whereNull('deleted_at')
            ->first();

        if ($getData_jml_usaha) {
            // denomerator
            $jml_denumerator = $getData_jml_usaha->jumlah;
        }

        if ($getData_jml_bina_usaha) {
            // numerator
            $jml_numerator = $getData_jml_bina_usaha->jumlah;
        }

        if ($jml_numerator != 0 && $jml_denumerator != 0) {
            @$persentase = ($jml_numerator / $jml_denumerator) * 100;
        }

        $persentase = round($persentase, 2);

        return [
            'numerator' => $jml_numerator,
            'denomerator' => $jml_denumerator,
            'persen' => $persentase,
        ];
    }

    public function getDashboardPKM_grafik_kesjaor_sekolah($data_params = array())
    {
        // Get data grafik kesjaor sekolah Dashboard Puskesmas

        if ($data_params['tahun'] != '') {
            $req_tahun = $data_params['tahun'];
        } else {
            $req_tahun = date('Y');
        }

        // if ($data_params['bulan'] != '') {
        //     $req_month = $data_params['bulan'];
        // } else {
        //     $req_month = date('n');
        // }

        $id_puskesmas = $data_params['puskesmas_id'];

        $new_data = [];
        $old_data = [];

        $getData = pkm_pembinaan_kesjaor::select(DB::raw("puskesmas_id, tahun, bulan, ifnull( sekolah_jumlah, 0 ) AS sd_jumlah, ifnull( smp_jumlah, 0 ) AS smp_jumlah, ifnull( sma_jumlah, 0 ) AS sma_jumlah"))
            ->where('puskesmas_id', $id_puskesmas)
            ->where('tahun', $req_tahun)
            ->whereNull('deleted_at')
            ->orderBy('bulan', 'asc')
            ->get();


        if ($getData->isNotEmpty()) {
            $data = $getData->toArray();

            // manipulate data 1
            foreach ($data as $key => $val) {
                $index = $val['bulan'];

                $new_data['sd'][$index]['tahun'] = $val['tahun'];
                $new_data['sd'][$index]['bulan'] = $val['bulan'];
                $new_data['sd'][$index]['total'] = intVal($val['sd_jumlah']);

                $new_data['smp'][$index]['tahun'] = $val['tahun'];
                $new_data['smp'][$index]['bulan'] = $val['bulan'];
                $new_data['smp'][$index]['total'] = intVal($val['smp_jumlah']);

                $new_data['sma'][$index]['tahun'] = $val['tahun'];
                $new_data['sma'][$index]['bulan'] = $val['bulan'];
                $new_data['sma'][$index]['total'] = intVal($val['sma_jumlah']);
            }

            // manipulate data 2
            for ($i = 1; $i <= 12; $i++) {
                $index = $i;

                if (!array_key_exists($i, $new_data['sd'])) {
                    $new_data['sd'][$index]['tahun'] = $req_tahun;
                    $new_data['sd'][$index]['bulan'] = $i;
                    $new_data['sd'][$index]['total'] = 0;
                }

                if (!array_key_exists($i, $new_data['smp'])) {
                    $new_data['smp'][$index]['tahun'] = $req_tahun;
                    $new_data['smp'][$index]['bulan'] = $i;
                    $new_data['smp'][$index]['total'] = 0;
                }

                if (!array_key_exists($i, $new_data['sma'])) {
                    $new_data['sma'][$index]['tahun'] = $req_tahun;
                    $new_data['sma'][$index]['bulan'] = $i;
                    $new_data['sma'][$index]['total'] = 0;
                }
            }
        } else {
            // data kosong
            for ($i = 1; $i <= 12; $i++) {
                $index = $i;

                $new_data['sd'][$index]['tahun'] = $req_tahun;
                $new_data['sd'][$index]['bulan'] = $i;
                $new_data['sd'][$index]['total'] = 0;

                $new_data['smp'][$index]['tahun'] = $req_tahun;
                $new_data['smp'][$index]['bulan'] = $i;
                $new_data['smp'][$index]['total'] = 0;

                $new_data['sma'][$index]['tahun'] = $req_tahun;
                $new_data['sma'][$index]['bulan'] = $i;
                $new_data['sma'][$index]['total'] = 0;
            }
        }

        ksort($new_data['sd']);
        ksort($new_data['smp']);
        ksort($new_data['sma']);

        // manipulate data 3
        foreach ($new_data['sd'] as $key => $val) {
            $old_data['sd'][] = $val['total'];
        }

        foreach ($new_data['smp'] as $key => $val) {
            $old_data['smp'][] = $val['total'];
        }

        foreach ($new_data['sma'] as $key => $val) {
            $old_data['sma'][] = $val['total'];
        }

        unset($new_data);
        $new_data = $old_data;
        unset($old_data);

        return $new_data;
    }

    public function getDashboardKebJas($data_params = array())
    {
        if ($data_params['tahun'] != '') {
            $req_tahun = $data_params['tahun'];
        } else {
            $req_tahun = date('Y');
        }

        $id_puskesmas = $data_params['puskesmas_id'];

        $new_data = [];
        $old_data = [];

        $getData = pkm_pembinaan_kesjaor::select(DB::raw("puskesmas_id, tahun, bulan, (IFNULL(sekolah_total_siswa, 0)+IFNULL(smp_total_siswa, 0)+IFNULL(sma_total_siswa, 0)) AS jumlah"))
            ->where('puskesmas_id', $id_puskesmas)
            ->where('tahun', $req_tahun)
            ->whereNull('deleted_at')
            ->orderBy('bulan', 'asc')
            ->get();

        $getData2 = pembinaan_asn::select(DB::raw("puskesmas_id, tahun, bulan, SUM(jumlah_ukur) AS jumlah"))
            ->where('puskesmas_id', $id_puskesmas)
            ->where('tahun', $req_tahun)
            ->whereNull('deleted_at')
            ->groupBy('bulan')
            ->orderBy('bulan', 'asc')
            ->get();

        $getData3 = pembinaan_haji::select(DB::raw("puskesmas_id, tahun, bulan, SUM(jumlah_ukur_calon_haji) AS jumlah"))
            ->where('puskesmas_id', $id_puskesmas)
            ->where('tahun', $req_tahun)
            ->whereNull('deleted_at')
            ->groupBy('bulan')
            ->orderBy('bulan', 'asc')
            ->get();

        if ($getData->isNotEmpty()) {
            $data = $getData->toArray();

            // manipulate data 1
            foreach ($data as $key => $val) {
                $index = $val['bulan'];

                $new_data['Sekolah'][$index]['tahun'] = $val['tahun'];
                $new_data['Sekolah'][$index]['bulan'] = $val['bulan'];
                $new_data['Sekolah'][$index]['total'] = intVal($val['jumlah']);
            }

            // manipulate data 2
            for ($i = 1; $i <= 12; $i++) {
                $index = $i;

                if (!array_key_exists($i, $new_data['Sekolah'])) {
                    $new_data['Sekolah'][$index]['tahun'] = $req_tahun;
                    $new_data['Sekolah'][$index]['bulan'] = $i;
                    $new_data['Sekolah'][$index]['total'] = 0;
                }
            }
        } else {
            // data kosong
            for ($i = 1; $i <= 12; $i++) {
                $index = $i;

                $new_data['Sekolah'][$index]['tahun'] = $req_tahun;
                $new_data['Sekolah'][$index]['bulan'] = $i;
                $new_data['Sekolah'][$index]['total'] = 0;
            }
        }

        if ($getData2->isNotEmpty()) {
            $data = $getData2->toArray();

            // manipulate data 1
            foreach ($data as $key => $val) {
                $index = $val['bulan'];

                $new_data['Pekerja'][$index]['tahun'] = $val['tahun'];
                $new_data['Pekerja'][$index]['bulan'] = $val['bulan'];
                $new_data['Pekerja'][$index]['total'] = intVal($val['jumlah']);
            }

            // manipulate data 2
            for ($i = 1; $i <= 12; $i++) {
                $index = $i;

                if (!array_key_exists($i, $new_data['Pekerja'])) {
                    $new_data['Pekerja'][$index]['tahun'] = $req_tahun;
                    $new_data['Pekerja'][$index]['bulan'] = $i;
                    $new_data['Pekerja'][$index]['total'] = 0;
                }
            }
        } else {
            // data kosong
            for ($i = 1; $i <= 12; $i++) {
                $index = $i;

                $new_data['Pekerja'][$index]['tahun'] = $req_tahun;
                $new_data['Pekerja'][$index]['bulan'] = $i;
                $new_data['Pekerja'][$index]['total'] = 0;
            }
        }

        if ($getData3->isNotEmpty()) {
            $data = $getData3->toArray();

            // manipulate data 1
            foreach ($data as $key => $val) {
                $index = $val['bulan'];

                $new_data['Haji'][$index]['tahun'] = $val['tahun'];
                $new_data['Haji'][$index]['bulan'] = $val['bulan'];
                $new_data['Haji'][$index]['total'] = intVal($val['jumlah']);
            }

            // manipulate data 2
            for ($i = 1; $i <= 12; $i++) {
                $index = $i;

                if (!array_key_exists($i, $new_data['Haji'])) {
                    $new_data['Haji'][$index]['tahun'] = $req_tahun;
                    $new_data['Haji'][$index]['bulan'] = $i;
                    $new_data['Haji'][$index]['total'] = 0;
                }
            }
        } else {
            // data kosong
            for ($i = 1; $i <= 12; $i++) {
                $index = $i;

                $new_data['Haji'][$index]['tahun'] = $req_tahun;
                $new_data['Haji'][$index]['bulan'] = $i;
                $new_data['Haji'][$index]['total'] = 0;
            }
        }

        ksort($new_data['Sekolah']);
        ksort($new_data['Pekerja']);
        ksort($new_data['Haji']);

        // manipulate data 3
        foreach ($new_data['Sekolah'] as $key => $val) {
            $old_data['Sekolah'][] = $val['total'];
        }
        foreach ($new_data['Pekerja'] as $key => $val) {
            $old_data['Pekerja'][] = $val['total'];
        }
        foreach ($new_data['Haji'] as $key => $val) {
            $old_data['Haji'][] = $val['total'];
        }

        unset($new_data);
        $new_data = $old_data;
        unset($old_data);
        return $new_data;
    }

    public function getDashboardPelKesGa($data_params = array())
    {
        if ($data_params['tahun'] != '') {
            $req_tahun = $data_params['tahun'];
        } else {
            $req_tahun = date('Y');
        }

        $id_puskesmas = $data_params['puskesmas_id'];

        $new_data = [];
        $old_data = [];

        $getData = pelayanan_kesorga::select(DB::raw("puskesmas_id, tahun, bulan, cidera_olahraga, edukasi_bbtt"))
            ->where('puskesmas_id', $id_puskesmas)
            ->where('tahun', $req_tahun)
            ->whereNull('deleted_at')
            ->orderBy('bulan', 'asc')
            ->get();

        if ($getData->isNotEmpty()) {
            $data = $getData->toArray();

            // manipulate data 1
            foreach ($data as $key => $val) {
                $index = $val['bulan'];

                $new_data['Cidera_Olahraga'][$index]['tahun'] = $val['tahun'];
                $new_data['Cidera_Olahraga'][$index]['bulan'] = $val['bulan'];
                $new_data['Cidera_Olahraga'][$index]['total'] = intVal($val['cidera_olahraga']);

                $new_data['Edukasi_BBTT'][$index]['tahun'] = $val['tahun'];
                $new_data['Edukasi_BBTT'][$index]['bulan'] = $val['bulan'];
                $new_data['Edukasi_BBTT'][$index]['total'] = intVal($val['edukasi_bbtt']);
            }

            // manipulate data 2
            for ($i = 1; $i <= 12; $i++) {
                $index = $i;

                if (!array_key_exists($i, $new_data['Cidera_Olahraga'])) {
                    $new_data['Cidera_Olahraga'][$index]['tahun'] = $req_tahun;
                    $new_data['Cidera_Olahraga'][$index]['bulan'] = $i;
                    $new_data['Cidera_Olahraga'][$index]['total'] = 0;
                }

                if (!array_key_exists($i, $new_data['Edukasi_BBTT'])) {
                    $new_data['Edukasi_BBTT'][$index]['tahun'] = $req_tahun;
                    $new_data['Edukasi_BBTT'][$index]['bulan'] = $i;
                    $new_data['Edukasi_BBTT'][$index]['total'] = 0;
                }
            }
        } else {
            // data kosong
            for ($i = 1; $i <= 12; $i++) {
                $index = $i;

                $new_data['Cidera_Olahraga'][$index]['tahun'] = $req_tahun;
                $new_data['Cidera_Olahraga'][$index]['bulan'] = $i;
                $new_data['Cidera_Olahraga'][$index]['total'] = 0;

                $new_data['Edukasi_BBTT'][$index]['tahun'] = $req_tahun;
                $new_data['Edukasi_BBTT'][$index]['bulan'] = $i;
                $new_data['Edukasi_BBTT'][$index]['total'] = 0;
            }
        }

        ksort($new_data['Cidera_Olahraga']);
        ksort($new_data['Edukasi_BBTT']);

        // manipulate data 3
        foreach ($new_data['Cidera_Olahraga'] as $key => $val) {
            $old_data['Cidera_Olahraga'][] = $val['total'];
        }
        foreach ($new_data['Edukasi_BBTT'] as $key => $val) {
            $old_data['Edukasi_BBTT'][] = $val['total'];
        }

        unset($new_data);
        $new_data = $old_data;
        unset($old_data);
        return $new_data;
    }

    public function getDashboardPKM_bina_kelompok_kesjaor($data_params = array())
    {
        // Get data bina kelompok kesjaor Dashboard Puskesmas

        if ($data_params['tahun'] != '') {
            $req_tahun = $data_params['tahun'];
        } else {
            $req_tahun = date('Y');
        }

        // if ($data_params['bulan'] != '') {
        //     $req_month = $data_params['bulan'];
        // } else {
        //     $req_month = date('n');
        // }

        $id_puskesmas = $data_params['puskesmas_id'];

        $new_data = [
            'total_kelompok_hamil' => 0,
            'total_kelompok_lansia' => 0,
            'total_kelompok_masyarakat' => 0,
        ];

        // pkm_pembinaan_masyarakat
        $getData1 = pkm_pembinaan_kesjaor::select(DB::raw("puskesmas_id, sum(ifnull( senam_hamil_kelompok, 0 )) AS total_kelompok_hamil, sum(ifnull( senam_lansia_kelompok, 0 )) AS total_kelompok_lansia "))
            ->where('puskesmas_id', $id_puskesmas)
            ->where('tahun', $req_tahun)
            ->whereNull('deleted_at')
            ->first();

        $getData2 = pkm_pembinaan_masyarakat::select(DB::raw("puskesmas_id, sum( jumlah_kelompok_bina ) AS jumlah_kelompok_bina, sum( total_kelompok ) AS total_kelompok"))
            ->where('puskesmas_id', $id_puskesmas)
            ->where('tahun', $req_tahun)
            ->whereNull('deleted_at')
            ->first();


        if ($getData1) {
            $new_data['total_kelompok_hamil'] = $getData1->total_kelompok_hamil ?? 0;
            $new_data['total_kelompok_lansia'] = $getData1->total_kelompok_lansia ?? 0;
        }

        if ($getData2) {
            $new_data['total_kelompok_masyarakat'] = $getData2->jumlah_kelompok_bina ?? 0;
        }

        return $new_data;
    }

    public function saveTahunan($data_params = array(), $is_return_id = false)
    {
        $provinsi_id = $data_params['provinsi_id'];
        $kabupaten_id = $data_params['kabupaten_id'];
        $puskesmas_id = $data_params['puskesmas_id'];
        $user_id = $data_params['user_id'];
        $tahun = $data_params['tahun'];

        $variabel = $data_params['variabel'];
        $variabel_val = ($data_params['data'] ? '1' : '0');
        $id_tr_indikator = 0;

        $where = [
            'id_puskesmas' => $puskesmas_id,
            'tahun' => $tahun,
        ];

        $is_save = false;
        $processSave = 0;
        // $saveCond : 1=insert, 2=update
        $saveCond = 1;

        $getData = tr_entry_tahunan::where($where)->get();

        if ($getData->isNotEmpty()) {
            // data ada
            // update
            $dataSaveUpdate = [
                $variabel => $variabel_val,
                'updated_by' => $user_id,
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            $saveCond = 2;
            $processSave = tr_entry_tahunan::where($where)->update($dataSaveUpdate);
            $id_tr_indikator = $getData[0]->id;
        } else {
            // data kosong
            // insert
            $dataSave = [
                'id_provinsi' => $provinsi_id,
                'id_kabupaten' => $kabupaten_id,
                'id_puskesmas' => $puskesmas_id,
                'tahun' => $tahun,
                $variabel => $variabel_val,
                'created_by' => $user_id,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $saveCond = 1;
            $processSave = tr_entry_tahunan::insertGetId($dataSave);
            $id_tr_indikator = $processSave;
        }

        if ($processSave != 0) {
            // $id_tr_indikator = $processSave;
            $is_save = true;
        } else {
            $is_save = false;
        }

        if ($saveCond == 1) {
            // insert
            if ($is_save) {
                $msg = "Data berhasil disimpan";
            } else {
                $msg = "Data gagal disimpan";
            }
        } else if ($saveCond == 2) {
            // update
            if ($is_save) {
                $msg = "Data berhasil diupdate";
            } else {
                $msg = "Data gagal diupdate";
            }
        }

        $r = array('success' => $is_save, 'msg' => $msg);
        if ($is_return_id) {
            $r['id_tr_indikator'] = $id_tr_indikator;
        }

        return $r;
    }

    public function saveBulanan($data_params = array(), $is_return_id = false)
    {
        $provinsi_id = $data_params['provinsi_id'];
        $kabupaten_id = $data_params['kabupaten_id'];
        $puskesmas_id = $data_params['puskesmas_id'];
        $user_id = $data_params['user_id'];
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];

        $variabel = $data_params['variabel'];
        $variabel_val = ($data_params['data'] ? '1' : '0');
        $id_tr_indikator = 0;

        $where = [
            'id_puskesmas' => $puskesmas_id,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        $is_save = false;
        $processSave = 0;
        // $saveCond : 1=insert, 2=update
        $saveCond = 1;

        $getData = tr_entry_bulanan::where($where)->get();

        if ($getData->isNotEmpty()) {
            // data Ada
            // Update
            $dataSaveUpdate = [
                $variabel => $variabel_val,
                'updated_by' => $user_id,
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            $saveCond = 2;
            $processSave = tr_entry_bulanan::where($where)->update($dataSaveUpdate);
            $id_tr_indikator = $getData[0]->id;
        } else {
            // data Kosong
            // insert
            $dataSave = [
                'id_provinsi' => $provinsi_id,
                'id_kabupaten' => $kabupaten_id,
                'id_puskesmas' => $puskesmas_id,
                'bulan' => $bulan,
                'tahun' => $tahun,
                $variabel => $variabel_val,
                'created_by' => $user_id,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $saveCond = 1;
            $processSave = tr_entry_bulanan::insertGetId($dataSave);
            $id_tr_indikator = $processSave;
        }

        if ($processSave != 0) {
            // $id_tr_indikator = $processSave;
            $is_save = true;
        } else {
            $is_save = false;
        }

        if ($saveCond == 1) {
            // insert
            if ($is_save) {
                $msg = "Data berhasil disimpan";
            } else {
                $msg = "Data gagal disimpan";
            }
        } elseif ($saveCond == 2) {
            // update
            if ($is_save) {
                $msg = "Data berhasil diupdate";
            } else {
                $msg = "Data gagal diupdate";
            }
        }

        $r = array('success' => $is_save, 'msg' => $msg);
        if ($is_return_id) {
            $r['id_tr_indikator'] = $id_tr_indikator;
        }

        return $r;
    }

    public function saveTahunanDetail($data_params = array())
    {
        $id_entry = $data_params['id_entry'];
        $variabel = $data_params['variabel'];
        $data_serr = $data_params['data_serr'];
        $type = $data_params['type'];
        $user_id = $data_params['user_id'];

        $where = [
            'id_entry' => $id_entry,
            'variabel' => $variabel,
        ];

        $is_save = false;
        $processSave = 0;
        // $saveCond : 1=insert, 2=update
        $saveCond = 1;

        $getData = tr_entry_tahunan_dtl::where($where)->get();

        if ($getData->isNotEmpty()) {
            // data ada
            // update
            $dataSaveUpdate = [
                'data_serr' => $data_serr,
                'updated_by' => $user_id,
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            $saveCond = 2;
            $processSave = tr_entry_tahunan_dtl::where($where)->update($dataSaveUpdate);
        } else {
            // data kosong
            // insert
            $dataSave = [
                'id_entry' => $id_entry,
                'variabel' => $variabel,
                'data_serr' => $data_serr,
                'type' => $type,
                'created_by' => $user_id,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $saveCond = 1;
            $processSave = tr_entry_tahunan_dtl::insert($dataSave);
        }

        if ($processSave != 0) {
            // $id_tr_indikator = $processSave;
            $is_save = true;
        } else {
            $is_save = false;
        }

        if ($saveCond == 1) {
            // insert
            if ($is_save) {
                $msg = "Data berhasil disimpan";
            } else {
                $msg = "Data gagal disimpan";
            }
        } else if ($saveCond == 2) {
            // update
            if ($is_save) {
                $msg = "Data berhasil diupdate";
            } else {
                $msg = "Data gagal diupdate";
            }
        }

        $r = array('success' => $is_save, 'msg' => $msg);
        return $r;
    }

    public function getDataTahunan($data_params = array())
    {
        if ($data_params['tahun'] != '') {
            $req_tahun = $data_params['tahun'];
        } else {
            $req_tahun = date('Y');
        }

        $new_data = array();
        $id_puskesmas = $data_params['puskesmas_id'];

        $variabel_1 = 'Tidak';
        $variabel_2 = 'Tidak';
        $variabel_3 = 'Tidak';
        $variabel_4 = 'Tidak';
        $variabel_5 = 'Tidak';
        $variabel_6 = 'Tidak';
        $variabel_7 = 'Tidak';
        $variabel_8 = 'Tidak';

        $where = [
            'tahun' => $req_tahun,
            'id_puskesmas' => $id_puskesmas,
        ];

        $getData = tr_entry_tahunan::where($where)->first();

        if ($getData) {
            $variabel_1 = ($getData->variabel_1 ? 'Ada' : 'Tidak');
            $variabel_2 = ($getData->variabel_2 ? 'Ada' : 'Tidak');
            $variabel_3 = ($getData->variabel_3 ? 'Ada' : 'Tidak');
            $variabel_4 = ($getData->variabel_4 ? 'Ada' : 'Tidak');
            $variabel_5 = ($getData->variabel_5 ? 'Ada' : 'Tidak');
            $variabel_6 = ($getData->variabel_6 ? 'Ada' : 'Tidak');
            $variabel_7 = ($getData->variabel_7 ? 'Ada' : 'Tidak');
            $variabel_8 = ($getData->variabel_8 ? 'Ada' : 'Tidak');
        }

        $new_data['variabel_1'] = $variabel_1;
        $new_data['variabel_2'] = $variabel_2;
        $new_data['variabel_3'] = $variabel_3;
        $new_data['variabel_4'] = $variabel_4;
        $new_data['variabel_5'] = $variabel_5;
        $new_data['variabel_6'] = $variabel_6;
        $new_data['variabel_7'] = $variabel_7;
        $new_data['variabel_8'] = $variabel_8;

        // dd($new_data);
        return $new_data;
    }

    public function getDataBulanan($data_params = array())
    {
        $scope = Auth::user()->scope;
        if ($data_params['tahun'] != '') {
            $req_tahun = $data_params['tahun'];
        } else {
            $req_tahun = date('Y');
        }

        $new_data = array();
        $old_data = array();
        $id_puskesmas = $data_params['puskesmas_id'];

        $where = [
            'tahun' => $req_tahun,
            'id_puskesmas' => $id_puskesmas,
        ];

        $getData = tr_entry_bulanan::where($where)->orderBy('bulan', 'asc')->get();

        if ($getData->isNotEmpty()) {
            // data ada
            $data = $getData->toArray();

            foreach ($data as $key => $val) {
                $index = $val['bulan'];

                $old_data[$index] = $val;
            }

            // dd($old_data);

            // manipulate 1
            // tampil berdasarkan variabel
            foreach ($old_data as $key => $val) {
                $index = $val['bulan'];
                foreach ($val as $keyz => $valz) {
                    // dd($keyz);

                    $index_name = $keyz;

                    if (strpos($index_name, "variabel") !== false) {
                        // dd($index_name);
                        // set index_name 'variabel_n'
                        $new_data[$index_name][$index]['nilai'] = $valz;
                        $new_data[$index_name][$index]['bulan'] = $index;
                        $new_data[$index_name][$index]['tahun'] = $req_tahun;
                    }
                }
            }

            // manipulate 2
            // loop bulan not exist
            for ($i = 1; $i <= 12; $i++) {
                for ($j = 1; $j <= 8; $j++) {
                    $variabel = 'variabel_' . $j;
                    if (!isset($variabel, $new_data[$variabel][$i])) {
                        $new_data[$variabel][$i]['nilai'] = null;
                        $new_data[$variabel][$i]['bulan'] = $i;
                        $new_data[$variabel][$i]['tahun'] = $req_tahun;
                    }
                }
            }
            // dd($new_data);
        } else {
            // data kosong
            for ($i = 1; $i <= 12; $i++) {
                for ($j = 1; $j <= 8; $j++) {
                    $variabel = 'variabel_' . $j;
                    if (!isset($variabel, $new_data[$variabel][$i])) {
                        $new_data[$variabel][$i]['nilai'] = null;
                        $new_data[$variabel][$i]['bulan'] = $i;
                        $new_data[$variabel][$i]['tahun'] = $req_tahun;
                    }
                }
            }
        }
        // dd($new_data);

        // manipulate data 3
        // sorting data by bulan
        unset($old_data);
        foreach ($new_data as $key => $val) {
            ksort($val);
            $old_data[$key] = $val;
        }
        $new_data = $old_data;

        return $new_data;
    }

    public function getIndikatorBulanan($data_params = array())
    {
        $id_puskesmas = $data_params['id_puskesmas'];
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];
        $id_variabel = $data_params['id_variabel'];
        $txt_variabel = $data_params['txt_variabel'];

        $where = [
            'id_puskesmas' => $id_puskesmas,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        $reff_indikator = array("2");

        $getdata = tr_entry_bulanan::select(DB::raw("id, bulan, tahun, " . $txt_variabel . " as value"))
            ->where($where)
            ->first();

        // if (in_array($id_variabel,$reff_indikator)) {
        //     $getdata = tr_entry_bulanan::select(DB::raw("id, bulan, tahun, " . $txt_variabel . " as value"))
        //         ->where($where)
        //         ->first();
        // } else {
        //     $getdata = false;
        //     $is_success = false;
        //     $msg = 'Masih Dalam Pengembangan';
        //     $data = [];
        // }

        if ($getdata) {
            $is_success = true;
            $msg = 'Data Tersedia';
            $data = $getdata->toArray();
        } else {
            $is_success = true;
            $msg = 'Data Kosong';
            $data = [
                'id' => '',
                'bulan' => $bulan,
                'tahun' => $tahun,
                'value' => 0,
            ];
        }


        $r = array('success' => $is_success, 'msg' => $msg, 'data' => $data);

        // dd($r);
        return $r;
    }

    public function save_PAK($data_params = array())
    {
        $puskesmas_id = $data_params['puskesmas_id'];
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];
        $icdx_id = $data_params['icdx_pak'];
        $jumlah = $data_params['jumlah_total_pak'];
        $jumlah_terduga = $data_params['jumlah_terduga_total_pak'];
        $jumlah_rujuk = $data_params['jumlah_rujuk_total_pak'];

        $temp_data = array();
        $dataSave = array();
        // dd($icdx_id);

        foreach ($icdx_id as $key => $val) {

            $temp_data[$key] = array(
                'puskesmas_id' => $puskesmas_id,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'sort_icdx' => $key,
                'icdx_id' => $val,
                'tipe' => 'pak',
                'jumlah' => $jumlah[$key],
                'jumlah_terduga' => $jumlah_terduga[$key],
                'jumlah_rujuk' => $jumlah_rujuk[$key],
            );
        }

        // dd($jumlah);

        $where = [
            'puskesmas_id' => $puskesmas_id,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        $num_temp_data = count($temp_data);
        // dd($num_temp_data);

        $getData1 = pkm_kerja_pak_kak::where($where)->get();
        $num_getData1 = count($getData1);
        // dd(count($getData1));

        if ($num_getData1 >= $num_temp_data) {
            $del_data = pkm_kerja_pak_kak::where($where)->delete();
            if ($del_data) {
                foreach ($temp_data as $key => $val) {

                    $dataSave = [
                        'puskesmas_id' => $val['puskesmas_id'],
                        'bulan' => $val['bulan'],
                        'tahun' => $val['tahun'],
                        'sort_icdx' => $val['sort_icdx'],
                        'icdx_id' => $val['icdx_id'],
                        'tipe' => $val['tipe'],
                        'jumlah' => $val['jumlah'],
                        'jumlah_terduga' => $val['jumlah_terduga'],
                        'jumlah_rujuk' => $val['jumlah_rujuk'],
                        'created_at' => date('Y-m-d H:i:s'),
                    ];
                    $processSave = pkm_kerja_pak_kak::insert($dataSave);
                }
            } else {
                $msg = "Data gagal disimpan";
            }

        } else {
            foreach ($temp_data as $key => $val) {
                $where['sort_icdx'] = $val['sort_icdx'];

                $getData = pkm_kerja_pak_kak::where($where)->get();
                // dd($getData->toArray());

                if ($getData->isNotEmpty()) {
                    $dataUpdate = [
                        'icdx_id' => $val['icdx_id'],
                        'jumlah' => $val['jumlah'],
                        'jumlah_terduga' => $val['jumlah_terduga'],
                        'jumlah_rujuk' => $val['jumlah_rujuk'],
                        'updated_at' => date('Y-m-d H:i:s'),
                    ];

                    $processSave = pkm_kerja_pak_kak::where($where)->update($dataUpdate);
                } else {
                    $dataSave = [
                        'puskesmas_id' => $val['puskesmas_id'],
                        'bulan' => $val['bulan'],
                        'tahun' => $val['tahun'],
                        'sort_icdx' => $val['sort_icdx'],
                        'icdx_id' => $val['icdx_id'],
                        'tipe' => $val['tipe'],
                        'jumlah' => $val['jumlah'],
                        'jumlah_terduga' => $val['jumlah_terduga'],
                        'jumlah_rujuk' => $val['jumlah_rujuk'],
                        'created_at' => date('Y-m-d H:i:s'),
                    ];
                    $processSave = pkm_kerja_pak_kak::insert($dataSave);
                }
            }
        }



        // dd($processSave);

        if ($processSave != 0) {
            // $id_tr_indikator = $processSave;
            $is_save = true;
        } else {
            $is_save = false;
        }

        if ($is_save) {
            $msg = "Data berhasil disimpan";
        } else {
            $msg = "Data gagal disimpan";
        }

        $r = array('success' => $is_save, 'msg' => $msg);
        return $is_save;
    }

    public function get_DataPAK($data_params = array())
    {
        $puskesmas_id = $data_params['puskesmas_id'];
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];

        $where = [
            'puskesmas_id' => $puskesmas_id,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        $getData = pkm_kerja_pak_kak::where($where)->get();

        if ($getData) {
            $is_success = true;
            $msg = 'Data Tersedia';
            $data = $getData->toArray();
        }

        $r = array('success' => $is_success, 'msg' => $msg, 'data' => $data);

        // dd($r);
        return $r;
    }

    public function getIndikatorTahunan($data_params = array())
    {
        $id_puskesmas = $data_params['id_puskesmas'];
        $tahun = $data_params['tahun'];
        $id_variabel = $data_params['id_variabel'];
        $txt_variabel = $data_params['txt_variabel'];

        $tr_entry = app(tr_entry_tahunan::class)->getTable();
        $tr_entry_dtl = app(tr_entry_tahunan_dtl::class)->getTable();

        $where = [
            'id_puskesmas' => $id_puskesmas,
            'tahun' => $tahun,
        ];

        $reff_indikator = array("2", "3");

        if (in_array($id_variabel, $reff_indikator)) {
            $getdata = tr_entry_tahunan::select(DB::raw($tr_entry . '.id,' . $tr_entry . '.' . $txt_variabel . ' as value,b.data_serr as reff_value,b.type'))
                ->leftjoin($tr_entry_dtl . ' as b', $tr_entry . '.id', '=', 'b.id_entry')
                ->where($tr_entry . '.id_puskesmas', $id_puskesmas)
                ->where($tr_entry . '.tahun', $tahun)
                ->where('b.variabel', $txt_variabel)
                ->first();
        } else {
            $getdata = tr_entry_tahunan::select(DB::raw("id, " . $txt_variabel . " as value"))
                ->where($where)
                ->first();
        }

        if ($getdata) {
            $is_success = true;
            $msg = 'Data Tersedia';
            $data = $getdata->toArray();
        } else {
            $is_success = false;
            $msg = 'Data Kosong';
            $data = [];
        }


        $r = array('success' => $is_success, 'msg' => $msg, 'data' => $data);

        // dd($r);
        return $r;
    }

    public function getUKK_PKM($data_params = array())
    {
        $new_data = array();
        $old_data = array();

        $id_puskesmas = $data_params['puskesmas_id'];
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];

        $ukk_table = app(Ukk::class)->getTable();

        $getData_Ukk = Ukk::select(DB::raw(
            $ukk_table . ".id, " .
            $ukk_table . ".nama_ukk, " .
            $ukk_table . ".kecamatan_id, b.nama AS kecamatan, " .
            $ukk_table . ".sektor_jenis_usaha AS jenis_usaha, " .
            $ukk_table . ".jumlah_anggota, " .
            $ukk_table . ".jumlah_kader, " .
            $ukk_table . ".potensi_risiko, IF(c.id, 1, 0) AS pembinaan"
        )
        )
            ->join('wil_kecamatan as b', $ukk_table . '.kecamatan_id', '=', 'b.id')
            ->leftjoin('tr_pembinaan_ukk as c', function ($join) use ($bulan, $tahun) {
                $ukk_table = app(Ukk::class)->getTable();
                $join->on($ukk_table . '.id', '=', 'c.id_ukk')
                    // ->where('c.bulan', '=',$bulan)
                    ->where('c.tahun', '=', $tahun);
            })
            ->where($ukk_table . '.puskesmas_id', $id_puskesmas)
            ->whereNull($ukk_table . '.deleted_at')
            ->get();
        // dd($getData_Ukk->toArray());

        if ($getData_Ukk->isNotEmpty()) {
            $data = $getData_Ukk->toArray();

            foreach ($data as $key => $val) {

                $new_data[] = (object) $val;
            }
        }

        // dd($data);

        return $new_data;
    }

    public function savePembUKK($data_params = array())
    {
        $id_ukk = $data_params['id_ukk'];
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];
        $user_id = $data_params['user_id'];
        $value = $data_params['value'];

        if ($value == 1) {
            // simpam data
            $dataSave = [
                'id_ukk' => $id_ukk,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'created_by' => $user_id,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $saveCond = 1;
            $processSave = tr_pembinaan_ukk::insert($dataSave);
        } else {
            // delete data
            $where = [
                'id_ukk' => $id_ukk,
                'bulan' => $bulan,
                'tahun' => $tahun,
            ];

            $getdata = tr_pembinaan_ukk::where($where)->get();
            // dd($getdata->isNotEmpty());
            if ($getdata->isNotEmpty()) {
                $processSave = tr_pembinaan_ukk::where($where)->delete();
            } else {
                $where2 = [
                    'id_ukk' => $id_ukk,
                    'tahun' => $tahun,
                ];

                $processSave = tr_pembinaan_ukk::where($where2)->delete();
            }

            $saveCond = 2;
        }

        if ($processSave != 0) {
            $is_save = true;
        } else {
            $is_save = false;
        }

        if ($saveCond == 1) {
            // insert
            if ($is_save) {
                $msg = "Data berhasil disimpan";
            } else {
                $msg = "Data gagal disimpan";
            }
        } elseif ($saveCond == 2) {
            // update
            if ($is_save) {
                $msg = "Data berhasil diupdate";
            } else {
                $msg = "Data gagal diupdate";
            }
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return $r;

    }

    public function saveUKK($data_params = array())
    {
        $puskesmas_id = $data_params['puskesmas_id'];
        $nama_ukk = $data_params['nama_ukk'];
        $provinsi_id = $data_params['provinsi_id'];
        $kabupaten_id = $data_params['kabupaten_id'];
        $kecamatan_id = $data_params['kecamatan_id'];
        $alamat = $data_params['alamat'];
        $sektor_jenis_usaha = $data_params['sektor_jenis_usaha'];
        $jumlah_anggota = $data_params['jumlah_anggota'];
        $jumlah_kader = $data_params['jumlah_kader'];
        $tanggal_pembentukan = $data_params['tanggal_pembentukan'];
        $potensi_risiko = $data_params['potensi_risiko'];
        $user_id = $data_params['user_id'];

        $data_save = [
            'puskesmas_id' => $puskesmas_id,
            'nama_ukk' => $nama_ukk,
            'provinsi_id' => $provinsi_id,
            'kabupaten_id' => $kabupaten_id,
            'kecamatan_id' => $kecamatan_id,
            'alamat' => $alamat,
            'sektor_jenis_usaha' => $sektor_jenis_usaha,
            'jumlah_anggota' => $jumlah_anggota,
            'jumlah_kader' => $jumlah_kader,
            'tanggal_pembentukan' => $tanggal_pembentukan,
            'potensi_risiko' => $potensi_risiko,
            'user_id' => $user_id,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $processSave = Ukk::insert($data_save);

        if ($processSave != 0) {
            $is_save = true;
            $msg = "Data berhasil disimpan";
        } else {
            $is_save = false;
            $msg = "Data gagal disimpan";
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return $r;
    }

    public function editUKK($data_params = array())
    {
        $id_ukk = $data_params['id_ukk'];
        $nama_ukk = $data_params['nama_ukk'];
        $kecamatan_id = $data_params['kecamatan_id'];
        $alamat = $data_params['alamat'];
        $sektor_jenis_usaha = $data_params['sektor_jenis_usaha'];
        $jumlah_anggota = $data_params['jumlah_anggota'];
        $jumlah_kader = $data_params['jumlah_kader'];
        $tanggal_pembentukan = $data_params['tanggal_pembentukan'];
        $potensi_risiko = $data_params['potensi_risiko'];

        $data_save = [
            'nama_ukk' => $nama_ukk,
            'kecamatan_id' => $kecamatan_id,
            'alamat' => $alamat,
            'sektor_jenis_usaha' => $sektor_jenis_usaha,
            'jumlah_anggota' => $jumlah_anggota,
            'jumlah_kader' => $jumlah_kader,
            'tanggal_pembentukan' => $tanggal_pembentukan,
            'potensi_risiko' => $potensi_risiko,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $where = [
            'id' => $id_ukk,
        ];

        $processSave = Ukk::where($where)->update($data_save);

        if ($processSave != 0) {
            $is_save = true;
            $msg = "Data berhasil diupdate";
        } else {
            $is_save = false;
            $msg = "Data gagal diupdate";
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return $r;
    }

    public function getPerusahaan_PKM($data_params = array())
    {
        $new_data = array();

        $id_puskesmas = $data_params['puskesmas_id'];
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];
        // $id_puskesmas = 2512;
        // $bulan = 1;
        // $tahun = 2022;

        $kerjas_table = app(bina_perusahaan::class)->getTable();

        $getData_kerjas = bina_perusahaan::select(DB::raw(
            $kerjas_table . ".id, " .
            $kerjas_table . ".nama, " .
            $kerjas_table . ".alamat, " .
            $kerjas_table . ".jenis, IF(b.id, 1, 0) AS pembinaan"
        )
        )
            ->leftjoin('upaya_kesehatan_kerjas as b', function ($join) use ($bulan, $tahun) {
                $kerjas_table = app(bina_perusahaan::class)->getTable();
                $join->on($kerjas_table . '.id', '=', 'b.tipe_id')
                    ->where('b.tipe', '=', 'perusahaan')
                    // ->where('c.bulan', '=',$bulan)
                    ->where('b.tahun', '=', $tahun);
            })
            ->where($kerjas_table . '.puskesmas_id', $id_puskesmas)
            ->whereNull($kerjas_table . '.deleted_at')
            ->get();

        // dd($getData_kerjas->toArray());

        if ($getData_kerjas->isNotEmpty()) {
            $data = $getData_kerjas->toArray();

            foreach ($data as $key => $val) {

                $new_data[] = (object) $val;
            }
        }

        // dd($new_data);

        return $new_data;
    }

    public function savePembPerusahaan($data_params = array())
    {
        $puskesmas_id = Auth::user()->puskesmas_id;

        $user_id = $data_params['user_id'];
        $id_bina_kerja = $data_params['id_bina_kerja'];
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];
        $pelaksanaan5r = $data_params['pelaksanaan5r'];
        $pengetahuan_kesehatan = $data_params['pengetahuan_kesehatan'];
        $kespro = $data_params['kespro'];
        $ruang_asi = $data_params['ruang_asi'];
        $perilaku_sehat = $data_params['perilaku_sehat'];
        $gizi_pekerja = $data_params['gizi_pekerja'];
        $k3 = $data_params['k3'];
        $identifikasi_bahaya = $data_params['identifikasi_bahaya'];
        $penyediaan_apd = $data_params['penyediaan_apd'];
        $periksa_berkala = $data_params['periksa_berkala'];
        $periksa_bugar = $data_params['periksa_bugar'];
        $dll = $data_params['dll'];

        $where_bina = [
            'tipe_id' => $id_bina_kerja,
            'tipe' => 'perusahaan',
            'tahun' => $tahun,
        ];
        $get_bina = DB::table('upaya_kesehatan_kerjas')->where($where_bina)->get();

        // dd($get_bina->first()->id);

        if ($pelaksanaan5r == null && $pengetahuan_kesehatan == null && $kespro == null && $ruang_asi == null && $perilaku_sehat == null && $gizi_pekerja == null && $k3 == null && $identifikasi_bahaya == null && $penyediaan_apd == null && $periksa_berkala == null && $periksa_bugar == null && $dll == null) {
            $valid = false;
        } else {
            $valid = true;
        }

        if ($valid) {
            if ($get_bina->isNotEmpty()) {
                // data ada
                // update data pembinaan

                $data_update_bina = [
                    'bulan' => $bulan,
                    'pelaksanaan5r' => $pelaksanaan5r,
                    'pengetahuan_kesehatan' => $pengetahuan_kesehatan,
                    'kespro' => $kespro,
                    'ruang_asi' => $ruang_asi,
                    'perilaku_sehat' => $perilaku_sehat,
                    'gizi_pekerja' => $gizi_pekerja,
                    'k3' => $k3,
                    'identifikasi_bahaya' => $identifikasi_bahaya,
                    'penyediaan_apd' => $penyediaan_apd,
                    'periksa_berkala' => $periksa_berkala,
                    'periksa_bugar' => $periksa_bugar,
                    'dll' => $dll,

                    'updated_at' => date('Y-m-d H:i:s'),
                ];

                // dd($data_update_bina);

                $processSave = DB::table('upaya_kesehatan_kerjas')->where($where_bina)->update($data_update_bina);

                $saveCond = 2;
            } else {
                // data kosong
                //insert
                $data_save_bina = [
                    'tipe_id' => $id_bina_kerja,
                    'tipe' => 'perusahaan',
                    'tahun' => $tahun,
                    'bulan' => $bulan,
                    'puskesmas_id' => $puskesmas_id,

                    'pelaksanaan5r' => $pelaksanaan5r,
                    'pengetahuan_kesehatan' => $pengetahuan_kesehatan,
                    'kespro' => $kespro,
                    'ruang_asi' => $ruang_asi,
                    'perilaku_sehat' => $perilaku_sehat,
                    'gizi_pekerja' => $gizi_pekerja,
                    'k3' => $k3,
                    'identifikasi_bahaya' => $identifikasi_bahaya,
                    'penyediaan_apd' => $penyediaan_apd,
                    'periksa_berkala' => $periksa_berkala,
                    'periksa_bugar' => $periksa_bugar,
                    'dll' => $dll,

                    'created_at' => date('Y-m-d H:i:s'),
                ];

                $processSave = DB::table('upaya_kesehatan_kerjas')->insert($data_save_bina);
                $saveCond = 1;
            }
        } else {
            if ($get_bina->isNotEmpty()) {
                // data ada
                // hapus data pembinaan

                $processSave = DB::table('upaya_kesehatan_kerjas')->where($where_bina)->delete();

                $saveCond = 2;
            } else {
                $processSave = 1;
                $saveCond = 2;
            }
        }

        if ($processSave != 0) {
            $is_save = true;
        } else {
            $is_save = false;
        }

        if ($saveCond == 1) {
            // insert
            if ($is_save) {
                $msg = "Data berhasil disimpan";
            } else {
                $msg = "Data gagal disimpan";
            }
        } elseif ($saveCond == 2) {
            // update
            if ($is_save) {
                $msg = "Data berhasil diupdate";
            } else {
                $msg = "Data gagal diupdate";
            }
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return $r;
    }

    public function savePerusahaan($data_params = array())
    {
        $puskesmas_id = $data_params['puskesmas_id'];
        $user_id = $data_params['user_id'];
        $nama = $data_params['nama'];
        $alamat = $data_params['alamat'];
        $jenis = $data_params['jenis'];
        $jumlah_pekerja = $data_params['jumlah_pekerja'];
        $jumlah_pekerja_perempuan = $data_params['jumlah_pekerja_perempuan'];
        $jumlah_bina = $data_params['jumlah_bina'];
        $total_perusahaan = $data_params['total_perusahaan'];
        $gp2sp = $data_params['gp2sp'];

        $data_save = [
            'puskesmas_id' => $puskesmas_id,
            'user_id' => $user_id,
            'nama' => $nama,
            'alamat' => $alamat,
            'jenis' => $jenis,
            'jumlah_pekerja' => $jumlah_pekerja,
            'jumlah_pekerja_perempuan' => $jumlah_pekerja_perempuan,
            'jumlah_bina' => $jumlah_bina,
            'total_perusahaan' => $total_perusahaan,
            'laksanakan_gp2sp' => $gp2sp,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $processSave = bina_perusahaan::insert($data_save);

        if ($processSave != 0) {
            $is_save = true;
            $msg = "Data berhasil disimpan";
        } else {
            $is_save = false;
            $msg = "Data gagal disimpan";
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return $r;
    }

    public function editPerusahaan($data_params = array())
    {
        $puskesmas_id = $data_params['puskesmas_id'];
        $user_id = $data_params['user_id'];
        $id_perusahaan = $data_params['id_perusahaan'];
        $nama = $data_params['nama'];
        $alamat = $data_params['alamat'];
        $jenis = $data_params['jenis'];
        $jumlah_pekerja = $data_params['jumlah_pekerja'];
        $jumlah_pekerja_perempuan = $data_params['jumlah_pekerja_perempuan'];
        $jumlah_bina = $data_params['jumlah_bina'];
        $total_perusahaan = $data_params['total_perusahaan'];
        $gp2sp = $data_params['gp2sp'];

        $data_save = [
            'puskesmas_id' => $puskesmas_id,
            'user_id' => $user_id,
            'nama' => $nama,
            'alamat' => $alamat,
            'jenis' => $jenis,
            'jumlah_pekerja' => $jumlah_pekerja,
            'jumlah_pekerja_perempuan' => $jumlah_pekerja_perempuan,
            'jumlah_bina' => $jumlah_bina,
            'total_perusahaan' => $total_perusahaan,
            'laksanakan_gp2sp' => $gp2sp,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $where = [
            'id' => $id_perusahaan,
        ];

        $processSave = bina_perusahaan::where($where)->update($data_save);

        if ($processSave != 0) {
            $is_save = true;
            $msg = "Data berhasil diupdate";
        } else {
            $is_save = false;
            $msg = "Data gagal diupdate";
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return $r;
    }

    public function saveFisikKesmas($data_params = array())
    {
        $puskesmas_id = $data_params['puskesmas_id'];
        $user_id = $data_params['user_id'];
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];
        $peregangan_type = $data_params['peregangan_type'];
        $senam_type = $data_params['senam_type'];
        $bugar_kurang_sekali = $data_params['bugar_kurang_sekali'];
        $bugar_kurang = $data_params['bugar_kurang'];
        $bugar_cukup = $data_params['bugar_cukup'];
        $bugar_baik = $data_params['bugar_baik'];
        $bugar_sangat_baik = $data_params['bugar_sangat_baik'];
        $bugar_total = $data_params['bugar_total'];

        $where = [
            'puskesmas_id' => $puskesmas_id,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        $get_data = pkm_olahraga_internals::where($where)->get();

        if ($get_data->isNotEmpty()) {
            // data ada. update

            $data_update = [
                'peregangan_type' => $peregangan_type,
                'senam_type' => $senam_type,
                'bugar_kurang_sekali' => $bugar_kurang_sekali,
                'bugar_kurang' => $bugar_kurang,
                'bugar_cukup' => $bugar_cukup,
                'bugar_baik' => $bugar_baik,
                'bugar_sangat_baik' => $bugar_sangat_baik,
                'bugar_total' => $bugar_total,
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            $processSave = pkm_olahraga_internals::where($where)->update($data_update);
            $saveCond = 2;
        } else {
            // data kosong. insert
            $data_save = [
                'user_id' => $user_id,
                'puskesmas_id' => $puskesmas_id,

                'bulan' => $bulan,
                'tahun' => $tahun,

                'peregangan_type' => $peregangan_type,
                'senam_type' => $senam_type,
                'bugar_kurang_sekali' => $bugar_kurang_sekali,
                'bugar_kurang' => $bugar_kurang,
                'bugar_cukup' => $bugar_cukup,
                'bugar_baik' => $bugar_baik,
                'bugar_sangat_baik' => $bugar_sangat_baik,
                'bugar_total' => $bugar_total,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $processSave = pkm_olahraga_internals::insert($data_save);
            $saveCond = 1;
        }

        if ($processSave != 0) {
            $is_save = true;
        } else {
            $is_save = false;
        }

        if ($saveCond == 1) {
            // insert
            if ($is_save) {
                $msg = "Data berhasil disimpan";
            } else {
                $msg = "Data gagal disimpan";
            }
        } elseif ($saveCond == 2) {
            // update
            if ($is_save) {
                $msg = "Data berhasil diupdate";
            } else {
                $msg = "Data gagal diupdate";
            }
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return $r;
    }

    public function saveKebjasSekolah($data_params = array())
    {
        $user_id = Auth::user()->id;
        $puskesmas_id = Auth::user()->puskesmas_id;

        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];

        $sekolah_jumlah = $data_params['sekolah_jumlah'];
        $sekolah_total_siswa = $data_params['sekolah_total_siswa'];
        $sekolah_bugar_sangat_kurang = $data_params['sekolah_bugar_sangat_kurang'];
        $sekolah_bugar_kurang = $data_params['sekolah_bugar_kurang'];
        $sekolah_bugar_cukup = $data_params['sekolah_bugar_cukup'];
        $sekolah_bugar_baik = $data_params['sekolah_bugar_baik'];
        $sekolah_bugar_sangat_baik = $data_params['sekolah_bugar_sangat_baik'];
        $sekolah_bugar_total = $data_params['sekolah_bugar_total'];

        $smp_jumlah = $data_params['smp_jumlah'];
        $smp_total_siswa = $data_params['smp_total_siswa'];
        $smp_bugar_sangat_kurang = $data_params['smp_bugar_sangat_kurang'];
        $smp_bugar_kurang = $data_params['smp_bugar_kurang'];
        $smp_bugar_cukup = $data_params['smp_bugar_cukup'];
        $smp_bugar_baik = $data_params['smp_bugar_baik'];
        $smp_bugar_sangat_baik = $data_params['smp_bugar_sangat_baik'];
        $smp_bugar_total = $data_params['smp_bugar_total'];

        $sma_jumlah = $data_params['sma_jumlah'];
        $sma_total_siswa = $data_params['sma_total_siswa'];
        $sma_bugar_sangat_kurang = $data_params['sma_bugar_sangat_kurang'];
        $sma_bugar_kurang = $data_params['sma_bugar_kurang'];
        $sma_bugar_cukup = $data_params['sma_bugar_cukup'];
        $sma_bugar_baik = $data_params['sma_bugar_baik'];
        $sma_bugar_sangat_baik = $data_params['sma_bugar_sangat_baik'];
        $sma_bugar_total = $data_params['sma_bugar_total'];

        $where = [
            'puskesmas_id' => $puskesmas_id,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        $get_data = pkm_olahraga_eksternals::where($where)->get();

        $data = [
            'sekolah_jumlah' => $sekolah_jumlah,
            'sekolah_total_siswa' => $sekolah_total_siswa,
            'sekolah_bugar_sangat_kurang' => $sekolah_bugar_sangat_kurang,
            'sekolah_bugar_kurang' => $sekolah_bugar_kurang,
            'sekolah_bugar_cukup' => $sekolah_bugar_cukup,
            'sekolah_bugar_baik' => $sekolah_bugar_baik,
            'sekolah_bugar_sangat_baik' => $sekolah_bugar_sangat_baik,
            'sekolah_bugar_total' => $sekolah_bugar_total,

            'smp_jumlah' => $smp_jumlah,
            'smp_total_siswa' => $smp_total_siswa,
            'smp_bugar_sangat_kurang' => $smp_bugar_sangat_kurang,
            'smp_bugar_kurang' => $smp_bugar_kurang,
            'smp_bugar_cukup' => $smp_bugar_cukup,
            'smp_bugar_baik' => $smp_bugar_baik,
            'smp_bugar_sangat_baik' => $smp_bugar_sangat_baik,
            'smp_bugar_total' => $smp_bugar_total,

            'sma_jumlah' => $sma_jumlah,
            'sma_total_siswa' => $sma_total_siswa,
            'sma_bugar_sangat_kurang' => $sma_bugar_sangat_kurang,
            'sma_bugar_kurang' => $sma_bugar_kurang,
            'sma_bugar_cukup' => $sma_bugar_cukup,
            'sma_bugar_baik' => $sma_bugar_baik,
            'sma_bugar_sangat_baik' => $sma_bugar_sangat_baik,
            'sma_bugar_total' => $sma_bugar_total,
        ];

        if ($get_data->isNotEmpty()) {
            $data['updated_at'] = date('Y-m-d H:i:s');
            // dd($data);
            $processSave = pkm_olahraga_eksternals::where($where)->update($data);
            $saveCond = 2;
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $data['puskesmas_id'] = $puskesmas_id;
            $data['bulan'] = $bulan;
            $data['tahun'] = $tahun;
            $data['user_id'] = $user_id;
            // dd($data);
            $processSave = pkm_olahraga_eksternals::insert($data);
            $saveCond = 1;
        }

        if ($processSave != 0) {
            $is_save = true;
        } else {
            $is_save = false;
        }

        if ($saveCond == 1) {
            // insert
            if ($is_save) {
                $msg = "Data berhasil disimpan";
            } else {
                $msg = "Data gagal disimpan";
            }
        } elseif ($saveCond == 2) {
            // update
            if ($is_save) {
                $msg = "Data berhasil diupdate";
            } else {
                $msg = "Data gagal diupdate";
            }
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return $r;

    }

    public function saveKelompokBugar($data_params = array())
    {
        $user_id = Auth::user()->id;
        $puskesmas_id = Auth::user()->puskesmas_id;

        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];

        $kelompok_jumlah = $data_params['kelompok_jumlah'];
        $kelompok_total = $data_params['kelompok_total'];
        $kelompok_bugar_sangat_kurang = $data_params['kelompok_bugar_sangat_kurang'];
        $kelompok_bugar_kurang = $data_params['kelompok_bugar_kurang'];
        $kelompok_bugar_cukup = $data_params['kelompok_bugar_cukup'];
        $kelompok_bugar_baik = $data_params['kelompok_bugar_baik'];
        $kelompok_bugar_sangat_baik = $data_params['kelompok_bugar_sangat_baik'];
        $kelompok_bugar_total = $data_params['kelompok_bugar_total'];

        $where = [
            'puskesmas_id' => $puskesmas_id,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        $get_data = pkm_olahraga_eksternals::where($where)->get();

        $data = [

            'kelompok_jumlah' => $kelompok_jumlah,
            'kelompok_total' => $kelompok_total,
            'kelompok_bugar_sangat_kurang' => $kelompok_bugar_sangat_kurang,
            'kelompok_bugar_kurang' => $kelompok_bugar_kurang,
            'kelompok_bugar_cukup' => $kelompok_bugar_cukup,
            'kelompok_bugar_baik' => $kelompok_bugar_baik,
            'kelompok_bugar_sangat_baik' => $kelompok_bugar_sangat_baik,
            'kelompok_bugar_total' => $kelompok_bugar_total,
        ];

        if ($get_data->isNotEmpty()) {
            $data['updated_at'] = date('Y-m-d H:i:s');
            // dd($data);
            $processSave = pkm_olahraga_eksternals::where($where)->update($data);
            $saveCond = 2;
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $data['puskesmas_id'] = $puskesmas_id;
            $data['bulan'] = $bulan;
            $data['tahun'] = $tahun;
            $data['user_id'] = $user_id;
            // dd($data);
            $processSave = pkm_olahraga_eksternals::insert($data);
            $saveCond = 1;
        }

        if ($processSave != 0) {
            $is_save = true;
        } else {
            $is_save = false;
        }

        if ($saveCond == 1) {
            // insert
            if ($is_save) {
                $msg = "Data berhasil disimpan";
            } else {
                $msg = "Data gagal disimpan";
            }
        } elseif ($saveCond == 2) {
            // update
            if ($is_save) {
                $msg = "Data berhasil diupdate";
            } else {
                $msg = "Data gagal diupdate";
            }
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return $r;

    }

    public function saveKebjasLansia($data_params = array())
    {
        $user_id = Auth::user()->id;
        $puskesmas_id = Auth::user()->puskesmas_id;

        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];

        $senam_lansia_kelompok = $data_params['senam_lansia_kelompok'];
        $senam_lansia_total = $data_params['senam_lansia_total'];

        $where = [
            'puskesmas_id' => $puskesmas_id,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        $get_data = pkm_olahraga_eksternals::where($where)->get();

        $data = [
            'senam_lansia_kelompok' => $senam_lansia_kelompok,
            'senam_lansia_total' => $senam_lansia_total,
        ];

        if ($get_data->isNotEmpty()) {
            // data ada, update
            $data['updated_at'] = date('Y-m-d H:i:s');

            $processSave = pkm_olahraga_eksternals::where($where)->update($data);
            $saveCond = 2;
        } else {
            // data kosong, insert
            $data['created_at'] = date('Y-m-d H:i:s');
            $data['puskesmas_id'] = $puskesmas_id;
            $data['bulan'] = $bulan;
            $data['tahun'] = $tahun;
            $data['user_id'] = $user_id;

            $processSave = pkm_olahraga_eksternals::insert($data);
            $saveCond = 1;
        }

        if ($processSave != 0) {
            $is_save = true;
        } else {
            $is_save = false;
        }

        if ($saveCond == 1) {
            // insert
            if ($is_save) {
                $msg = "Data berhasil disimpan";
            } else {
                $msg = "Data gagal disimpan";
            }
        } elseif ($saveCond == 2) {
            // update
            if ($is_save) {
                $msg = "Data berhasil diupdate";
            } else {
                $msg = "Data gagal diupdate";
            }
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return $r;
    }

    public function saveKelgaBumil($data_params = array())
    {
        $user_id = Auth::user()->id;
        $puskesmas_id = Auth::user()->puskesmas_id;

        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];

        $senam_hamil_kelompok = $data_params['senam_hamil_kelompok'];
        $senam_hamil_total = $data_params['senam_hamil_total'];

        $where = [
            'puskesmas_id' => $puskesmas_id,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        $get_data = pkm_olahraga_eksternals::where($where)->get();

        $data = [
            'senam_hamil_kelompok' => $senam_hamil_kelompok,
            'senam_hamil_total' => $senam_hamil_total,
        ];

        if ($get_data->isNotEmpty()) {
            // data ada, update
            $data['updated_at'] = date('Y-m-d H:i:s');

            $processSave = pkm_olahraga_eksternals::where($where)->update($data);
            $saveCond = 2;
        } else {
            // data kosong, insert
            $data['created_at'] = date('Y-m-d H:i:s');
            $data['puskesmas_id'] = $puskesmas_id;
            $data['bulan'] = $bulan;
            $data['tahun'] = $tahun;
            $data['user_id'] = $user_id;

            $processSave = pkm_olahraga_eksternals::insert($data);
            $saveCond = 1;
        }

        if ($processSave != 0) {
            $is_save = true;
        } else {
            $is_save = false;
        }

        if ($saveCond == 1) {
            // insert
            if ($is_save) {
                $msg = "Data berhasil disimpan";
            } else {
                $msg = "Data gagal disimpan";
            }
        } elseif ($saveCond == 2) {
            // update
            if ($is_save) {
                $msg = "Data berhasil diupdate";
            } else {
                $msg = "Data gagal diupdate";
            }
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return $r;
    }

    public function savePelKesorga($data_params = array())
    {
        $user_id = Auth::user()->id;
        $puskesmas_id = Auth::user()->puskesmas_id;

        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];

        $cidera_olahraga = $data_params['cidera_olahraga'];
        $edukasi_bbtt = $data_params['edukasi_bbtt'];

        $where = [
            'puskesmas_id' => $puskesmas_id,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        $get_data = pelayanan_kesorga::where($where)->get();

        $data = [
            'cidera_olahraga' => $cidera_olahraga,
            'edukasi_bbtt' => $edukasi_bbtt,
        ];

        if ($get_data->isNotEmpty()) {
            // data ada, update
            $data['updated_at'] = date('Y-m-d H:i:s');

            $processSave = pelayanan_kesorga::where($where)->update($data);
            $saveCond = 2;
        } else {
            // data kosong, insert
            $data['created_at'] = date('Y-m-d H:i:s');
            $data['puskesmas_id'] = $puskesmas_id;
            $data['bulan'] = $bulan;
            $data['tahun'] = $tahun;
            $data['created_by'] = $user_id;

            $processSave = pelayanan_kesorga::insert($data);
            $saveCond = 1;
        }

        if ($processSave != 0) {
            $is_save = true;
        } else {
            $is_save = false;
        }

        if ($saveCond == 1) {
            // insert
            if ($is_save) {
                $msg = "Data berhasil disimpan";
            } else {
                $msg = "Data gagal disimpan";
            }
        } elseif ($saveCond == 2) {
            // update
            if ($is_save) {
                $msg = "Data berhasil diupdate";
            } else {
                $msg = "Data gagal diupdate";
            }
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return $r;
    }

    public function saveKebjasASN($data_params = array())
    {
        $user_id = Auth::user()->id;
        $puskesmas_id = Auth::user()->puskesmas_id;

        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];
        $jenis_instansi = $data_params['jenis_instansi'];
        $lokasi_kegiatan = $data_params['lokasi_kegiatan'];
        $jumlah_ukur = $data_params['jumlah_ukur'];
        $total_pegawai = $data_params['total_pegawai'];
        $bugar_pegawai_sangat_kurang = $data_params['bugar_pegawai_sangat_kurang'];
        $bugar_pegawai_kurang = $data_params['bugar_pegawai_kurang'];
        $bugar_pegawai_cukup = $data_params['bugar_pegawai_cukup'];
        $bugar_pegawai_baik = $data_params['bugar_pegawai_baik'];
        $bugar_pegawai_sangat_baik = $data_params['bugar_pegawai_sangat_baik'];
        $bugar_pegawai_total = $data_params['bugar_pegawai_total'];
        // $ukur_satu_kali = $data_params['ukur_satu_kali'];
        // $ukur_dua_kali = $data_params['ukur_dua_kali'];

        // dd($data_params);

        $data_save = [
            'puskesmas_id' => $puskesmas_id,
            'user_id' => $user_id,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'jenis_instansi' => $jenis_instansi,
            'lokasi_kegiatan' => $lokasi_kegiatan,
            'jumlah_ukur' => $jumlah_ukur,
            'total_pegawai' => $total_pegawai,
            'bugar_pegawai_sangat_kurang' => $bugar_pegawai_sangat_kurang,
            'bugar_pegawai_kurang' => $bugar_pegawai_kurang,
            'bugar_pegawai_cukup' => $bugar_pegawai_cukup,
            'bugar_pegawai_baik' => $bugar_pegawai_baik,
            'bugar_pegawai_sangat_baik' => $bugar_pegawai_sangat_baik,
            'bugar_pegawai_total' => $bugar_pegawai_total,
            // 'ukur_satu_kali' => $ukur_satu_kali,
            // 'ukur_dua_kali' => $ukur_dua_kali,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $processSave = pembinaan_asn::insert($data_save);

        if ($processSave != 0) {
            $is_save = true;
            $msg = "Data berhasil disimpan";
        } else {
            $is_save = false;
            $msg = "Data gagal disimpan";
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return $r;
    }

    public function editKebjasASN($data_params = array())
    {
        $user_id = Auth::user()->id;
        $puskesmas_id = Auth::user()->puskesmas_id;

        $id_kebjas_asn = $data_params['id_kebjas_asn'];
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];
        $jenis_instansi = $data_params['jenis_instansi'];
        $lokasi_kegiatan = $data_params['lokasi_kegiatan'];
        $jumlah_ukur = $data_params['jumlah_ukur'];
        $total_pegawai = $data_params['total_pegawai'];
        $bugar_pegawai_sangat_kurang = $data_params['bugar_pegawai_sangat_kurang'];
        $bugar_pegawai_kurang = $data_params['bugar_pegawai_kurang'];
        $bugar_pegawai_cukup = $data_params['bugar_pegawai_cukup'];
        $bugar_pegawai_baik = $data_params['bugar_pegawai_baik'];
        $bugar_pegawai_sangat_baik = $data_params['bugar_pegawai_sangat_baik'];
        $bugar_pegawai_total = $data_params['bugar_pegawai_total'];
        // $ukur_satu_kali = $data_params['ukur_satu_kali'];
        // $ukur_dua_kali = $data_params['ukur_dua_kali'];

        // dd($data_params);

        $data_save = [
            'puskesmas_id' => $puskesmas_id,
            'user_id' => $user_id,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'jenis_instansi' => $jenis_instansi,
            'lokasi_kegiatan' => $lokasi_kegiatan,
            'jumlah_ukur' => $jumlah_ukur,
            'total_pegawai' => $total_pegawai,
            'bugar_pegawai_sangat_kurang' => $bugar_pegawai_sangat_kurang,
            'bugar_pegawai_kurang' => $bugar_pegawai_kurang,
            'bugar_pegawai_cukup' => $bugar_pegawai_cukup,
            'bugar_pegawai_baik' => $bugar_pegawai_baik,
            'bugar_pegawai_sangat_baik' => $bugar_pegawai_sangat_baik,
            'bugar_pegawai_total' => $bugar_pegawai_total,
            // 'ukur_satu_kali' => $ukur_satu_kali,
            // 'ukur_dua_kali' => $ukur_dua_kali,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $where = [
            'id' => $id_kebjas_asn,
        ];

        $processSave = pembinaan_asn::where($where)->update($data_save);

        if ($processSave != 0) {
            $is_save = true;
            $msg = "Data berhasil diupdate";
        } else {
            $is_save = false;
            $msg = "Data gagal diupdate";
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return $r;
    }

    public function saveKebjasHaji($data_params = array())
    {
        $user_id = Auth::user()->id;
        $puskesmas_id = Auth::user()->puskesmas_id;

        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];

        $lokasi_kegiatan = $data_params['alamat'];
        $jumlah_calon_haji = $data_params['jumlah_calon_haji'];
        $jumlah_ukur_calon_haji = $data_params['jumlah_ukur_calon_haji'];
        $bugar_haji_sangat_kurang = $data_params['bugar_haji_sangat_kurang'];
        $bugar_haji_kurang = $data_params['bugar_haji_kurang'];
        $bugar_haji_cukup = $data_params['bugar_haji_cukup'];
        $bugar_haji_baik = $data_params['bugar_haji_baik'];
        $bugar_haji_sangat_baik = $data_params['bugar_haji_sangat_baik'];
        $bugar_haji_total = $data_params['bugar_haji_total'];
        // $ukur_satu_kali = $data_params['ukur_satu_kali'];
        // $ukur_dua_kali = $data_params['ukur_dua_kali'];

        // dd($data_params);

        $data_save = [
            'puskesmas_id' => $puskesmas_id,
            'user_id' => $user_id,
            'bulan' => $bulan,
            'tahun' => $tahun,

            'lokasi_kegiatan' => $lokasi_kegiatan,
            'jumlah_calon_haji' => $jumlah_calon_haji,
            'jumlah_ukur_calon_haji' => $jumlah_ukur_calon_haji,
            'bugar_haji_sangat_kurang' => $bugar_haji_sangat_kurang,
            'bugar_haji_kurang' => $bugar_haji_kurang,
            'bugar_haji_cukup' => $bugar_haji_cukup,
            'bugar_haji_baik' => $bugar_haji_baik,
            'bugar_haji_sangat_baik' => $bugar_haji_sangat_baik,
            'bugar_haji_total' => $bugar_haji_total,
            // 'ukur_satu_kali' => $ukur_satu_kali,
            // 'ukur_dua_kali' => $ukur_dua_kali,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $processSave = pembinaan_haji::insert($data_save);

        if ($processSave != 0) {
            $is_save = true;
            $msg = "Data berhasil disimpan";
        } else {
            $is_save = false;
            $msg = "Data gagal disimpan";
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return $r;
    }

    public function editKebjasHaji($data_params = array())
    {
        $user_id = Auth::user()->id;
        $puskesmas_id = Auth::user()->puskesmas_id;

        $id_kebjas_haji = $data_params['id_kebjas_haji'];
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];
        $lokasi_kegiatan = $data_params['alamat'];
        $jumlah_calon_haji = $data_params['jumlah_calon_haji'];
        $jumlah_ukur_calon_haji = $data_params['jumlah_ukur_calon_haji'];
        $bugar_haji_sangat_kurang = $data_params['bugar_haji_sangat_kurang'];
        $bugar_haji_kurang = $data_params['bugar_haji_kurang'];
        $bugar_haji_cukup = $data_params['bugar_haji_cukup'];
        $bugar_haji_baik = $data_params['bugar_haji_baik'];
        $bugar_haji_sangat_baik = $data_params['bugar_haji_sangat_baik'];
        $bugar_haji_total = $data_params['bugar_haji_total'];
        // $ukur_satu_kali = $data_params['ukur_satu_kali'];
        // $ukur_dua_kali = $data_params['ukur_dua_kali'];

        // dd($data_params);

        $data_save = [
            'puskesmas_id' => $puskesmas_id,
            'user_id' => $user_id,
            'bulan' => $bulan,
            'tahun' => $tahun,

            'lokasi_kegiatan' => $lokasi_kegiatan,
            'jumlah_calon_haji' => $jumlah_calon_haji,
            'jumlah_ukur_calon_haji' => $jumlah_ukur_calon_haji,
            'bugar_haji_sangat_kurang' => $bugar_haji_sangat_kurang,
            'bugar_haji_kurang' => $bugar_haji_kurang,
            'bugar_haji_cukup' => $bugar_haji_cukup,
            'bugar_haji_baik' => $bugar_haji_baik,
            'bugar_haji_sangat_baik' => $bugar_haji_sangat_baik,
            'bugar_haji_total' => $bugar_haji_total,
            // 'ukur_satu_kali' => $ukur_satu_kali,
            // 'ukur_dua_kali' => $ukur_dua_kali,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $where = [
            'id' => $id_kebjas_haji,
        ];

        $processSave = pembinaan_haji::where($where)->update($data_save);

        if ($processSave != 0) {
            $is_save = true;
            $msg = "Data berhasil diupdate";
        } else {
            $is_save = false;
            $msg = "Data gagal diupdate";
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return $r;
    }

    public function saveKelgaMas($data_params = array())
    {
        $user_id = Auth::user()->id;
        $puskesmas_id = Auth::user()->puskesmas_id;

        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];

        $jumlah_kelompok_bina = $data_params['jumlah_kelompok_bina'];
        $jenis_kelompok_bina = $data_params['jenis_kelompok_bina'];
        $total_kelompok = $data_params['total_kelompok'];
        $total_anggota = $data_params['total_anggota'];

        // dd($data_params);

        $data_save = [
            'puskesmas_id' => $puskesmas_id,
            'user_id' => $user_id,
            'bulan' => $bulan,
            'tahun' => $tahun,

            'jumlah_kelompok_bina' => $jumlah_kelompok_bina,
            'jenis' => $jenis_kelompok_bina,
            'total_kelompok' => $total_kelompok,
            'total_anggota' => $total_anggota,

            'created_at' => date('Y-m-d H:i:s'),
        ];

        $processSave = pembinaan_masyarakat::insert($data_save);

        if ($processSave != 0) {
            $is_save = true;
            $msg = "Data berhasil disimpan";
        } else {
            $is_save = false;
            $msg = "Data gagal disimpan";
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return $r;
    }

    public function editKelgaMas($data_params = array())
    {
        $user_id = Auth::user()->id;
        $puskesmas_id = Auth::user()->puskesmas_id;

        $id_kelga_kelmas = $data_params['id_kelga_kelmas'];
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];

        $jumlah_kelompok_bina = $data_params['jumlah_kelompok_bina'];
        $jenis_kelompok_bina = $data_params['jenis_kelompok_bina'];
        $total_kelompok = $data_params['total_kelompok'];
        $total_anggota = $data_params['total_anggota'];
        // dd($data_params);

        $data_save = [
            'puskesmas_id' => $puskesmas_id,
            'user_id' => $user_id,
            'bulan' => $bulan,
            'tahun' => $tahun,

            'jumlah_kelompok_bina' => $jumlah_kelompok_bina,
            'jenis' => $jenis_kelompok_bina,
            'total_kelompok' => $total_kelompok,
            'total_anggota' => $total_anggota,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $where = [
            'id' => $id_kelga_kelmas,
        ];

        $processSave = pembinaan_masyarakat::where($where)->update($data_save);

        if ($processSave != 0) {
            $is_save = true;
            $msg = "Data berhasil diupdate";
        } else {
            $is_save = false;
            $msg = "Data gagal diupdate";
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return $r;
    }

    public function getData_Dukung($data_params = array())
    {
        $new_data = array();
        $old_data = array();

        $bulan_str = [
            "Januari",
            "Februari",
            "Maret",
            "April",
            "Mei",
            "Juni",
            "Juli",
            "Agustus",
            "September",
            "Oktober",
            "November",
            "Desember"
        ];

        $id_puskesmas = $data_params['puskesmas_id'];
        $tahun = $data_params['tahun'];

        $where = [
            'puskesmas_id' => $id_puskesmas,
            'tahun' => $tahun,
        ];

        $get_data = data_dukung::where($where)->get();

        if ($get_data->isNotEmpty()) {
            $data = $get_data->toArray();
            // manipulate 1
            // siapkan data
            foreach ($data as $key => $val) {

                $index = $val['bulan'];

                $new_data[$index]['bulanInt'] = $index;
                $new_data[$index]['bulan'] = $bulan_str[$index - 1];
                $new_data[$index]['file_upload'] = $val['file_upload'];

                if ($val['file_upload'] == null) {
                    $new_data[$index]['status'] = '0';
                } else {
                    $new_data[$index]['status'] = '1';
                }
            }

            // manipulate 2
            // loop bulan not exist
            for ($i = 1; $i <= 12; $i++) {
                if (!isset($i, $new_data[$i])) {
                    $new_data[$i]['bulanInt'] = $i;
                    $new_data[$i]['bulan'] = $bulan_str[$i - 1];
                    $new_data[$i]['file_upload'] = null;
                    $new_data[$i]['status'] = '0';
                }
            }
            // dd($new_data);

        } else {
            // data kosong
            for ($i = 1; $i <= 12; $i++) {
                $new_data[$i]['bulanInt'] = $i;
                $new_data[$i]['bulan'] = $bulan_str[$i - 1];
                $new_data[$i]['file_upload'] = null;
                $new_data[$i]['status'] = '0';

            }
        }

        // sorting data by bulan
        unset($old_data);
        sort($new_data);
        foreach ($new_data as $key => $val) {
            $old_data[$key] = $val;
        }
        $new_data = $old_data;

        // dd($new_data);

        return $new_data;
    }

    public function saveData_Dukung($data_params = array())
    {
        $user_id = Auth::user()->id;

        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];
        $puskesmas_id = $data_params['puskesmas_id'];
        $file_upload = $data_params['file_upload'];

        $where = [
            'puskesmas_id' => $puskesmas_id,
            'tahun' => $tahun,
            'bulan' => $bulan,
        ];

        $get_data = data_dukung::where($where)->get();

        if ($get_data->isNotEmpty()) {
            // data ada, update
            $data_save = [
                'file_upload' => $file_upload,
                'user_id' => $user_id,
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $processSave = data_dukung::where($where)->update($data_save);
            $saveCond = 2;
        } else {
            // data kosong, insert
            $data_save = [
                'puskesmas_id' => $puskesmas_id,
                'tahun' => $tahun,
                'bulan' => $bulan,
                'file_upload' => $file_upload,
                'user_id' => $user_id,
                'created_at' => date('Y-m-d H:i:s'),
            ];

            $processSave = data_dukung::insert($data_save);
            $saveCond = 1;
        }

        if ($processSave != 0) {
            $is_save = true;
        } else {
            $is_save = false;
        }

        if ($saveCond == 1) {
            // insert
            if ($is_save) {
                $msg = "Data berhasil disimpan";
            } else {
                $msg = "Data gagal disimpan";
            }
        } elseif ($saveCond == 2) {
            // update
            if ($is_save) {
                $msg = "Data berhasil diupdate";
            } else {
                $msg = "Data gagal diupdate";
            }
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return $r;
    }

    public function getData_RekapPAK($data_params = array(), $is_excel = false)
    {
        $puskesmas_id = $data_params['puskesmas_id'];
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];

        $pak_table = app(pkm_kerja_pak_kak::class)->getTable();
        $getData = pkm_kerja_pak_kak::select(DB::raw(
            $pak_table . ".puskesmas_id, " .
            $pak_table . ".tahun, " .
            $pak_table . ".bulan, " .
            $pak_table . ".icdx_id, b.dx_okupasi,ifnull(SUM(" .
            $pak_table . ".jumlah),0) AS jumlah, ifnull(SUM(" .
            $pak_table . ".jumlah_terduga),0) AS jumlah_terduga, ifnull(SUM(" .
            $pak_table . ".jumlah_rujuk),0) AS jumlah_rujuk"
        )
        )
            ->leftjoin('icdx as b', $pak_table . '.icdx_id', '=', 'b.id')
            ->where($pak_table . '.puskesmas_id', $puskesmas_id)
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
        $puskesmas_id = $data_params['puskesmas_id'];
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];

        // Data UKK
        $ukk_table = app(Ukk::class)->getTable();
        $getData = Ukk::select(DB::raw(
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
            ->where($ukk_table . '.puskesmas_id', $puskesmas_id)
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
        $kabupaten_id = 159;
        $puskesmas_id = $data_params['puskesmas_id'];
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];

        $kerjas_table = app(bina_perusahaan::class)->getTable();
        $getData = bina_perusahaan::select(DB::raw(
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
            ->where('pkm.id_kabupaten', $kabupaten_id)
            // ->where($kerjas_table . '.puskesmas_id', $puskesmas_id)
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

    public function getData_RekapKebjas($data_params = array())
    {
        $puskesmas_id = $data_params['puskesmas_id'];
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];

        $getData = pkm_pembinaan_kesjaor::select(DB::raw("puskesmas_id, tahun, bulan, ( IFNULL(sekolah_bugar_sangat_kurang, 0) + IFNULL(smp_bugar_sangat_kurang, 0) + IFNULL(sma_bugar_sangat_kurang, 0) ) AS jumlah_sangat_kurang, ( IFNULL(sekolah_bugar_kurang, 0) + IFNULL(smp_bugar_kurang, 0) + IFNULL(sma_bugar_kurang, 0) ) AS jumlah_kurang, ( IFNULL(sekolah_bugar_cukup, 0) + IFNULL(smp_bugar_cukup, 0) + IFNULL(sma_bugar_cukup, 0) ) AS jumlah_cukup, ( IFNULL(sekolah_bugar_baik, 0) + IFNULL(smp_bugar_baik, 0) + IFNULL(sma_bugar_baik, 0) ) AS jumlah_baik, ( IFNULL(sekolah_bugar_sangat_baik, 0) + IFNULL(smp_bugar_sangat_baik, 0) + IFNULL(sma_bugar_sangat_baik, 0) ) AS jumlah_sangat_baik"))
            ->where('puskesmas_id', $puskesmas_id)
            ->where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->whereNull('deleted_at')
            ->get();

        $getData2 = pembinaan_asn::select(DB::raw("puskesmas_id, tahun, bulan, SUM(bugar_pegawai_sangat_kurang) AS jumlah_sangat_kurang, SUM(bugar_pegawai_kurang) AS jumlah_kurang, SUM(bugar_pegawai_cukup) AS jumlah_cukup, SUM(bugar_pegawai_baik) AS jumlah_baik, SUM(bugar_pegawai_sangat_baik) AS jumlah_sangat_baik"))
            ->where('puskesmas_id', $puskesmas_id)
            ->where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->whereNull('deleted_at')
            ->get();

        $getData3 = pembinaan_haji::select(DB::raw("puskesmas_id, tahun, bulan, SUM(bugar_haji_sangat_kurang) AS jumlah_sangat_kurang, SUM(bugar_haji_kurang) AS jumlah_kurang, SUM(bugar_haji_cukup) AS jumlah_cukup, SUM(bugar_haji_baik) AS jumlah_baik, SUM(bugar_haji_sangat_baik) AS jumlah_sangat_baik"))
            ->where('puskesmas_id', $puskesmas_id)
            ->where('tahun', $tahun)
            ->whereNull('deleted_at')
            ->groupBy('bulan')
            ->orderBy('bulan', 'asc')
            ->get();

        // dd($getData3);

        if ($getData->isNotEmpty()) {
            $val = $getData->toArray();

            $new_data[0]['tingkat'] = 'Sekolah';
            $new_data[0]['jumlah_sangat_kurang'] = $val[0]['jumlah_sangat_kurang'] ?? 0;
            $new_data[0]['jumlah_kurang'] = $val[0]['jumlah_kurang'] ?? 0;
            $new_data[0]['jumlah_cukup'] = $val[0]['jumlah_cukup'] ?? 0;
            $new_data[0]['jumlah_baik'] = $val[0]['jumlah_baik'] ?? 0;
            $new_data[0]['jumlah_sangat_baik'] = $val[0]['jumlah_sangat_baik'] ?? 0;
        } else {
            $new_data[0]['tingkat'] = 'Sekolah';
            $new_data[0]['jumlah_sangat_kurang'] = 0;
            $new_data[0]['jumlah_kurang'] = 0;
            $new_data[0]['jumlah_cukup'] = 0;
            $new_data[0]['jumlah_baik'] = 0;
            $new_data[0]['jumlah_sangat_baik'] = 0;
        }

        if ($getData2->isNotEmpty()) {
            $val = $getData2->toArray();

            $new_data[1]['tingkat'] = 'Pekerja';
            $new_data[1]['jumlah_sangat_kurang'] = $val[0]['jumlah_sangat_kurang'] ?? 0;
            $new_data[1]['jumlah_kurang'] = $val[0]['jumlah_kurang'] ?? 0;
            $new_data[1]['jumlah_cukup'] = $val[0]['jumlah_cukup'] ?? 0;
            $new_data[1]['jumlah_baik'] = $val[0]['jumlah_baik'] ?? 0;
            $new_data[1]['jumlah_sangat_baik'] = $val[0]['jumlah_sangat_baik'] ?? 0;
        } else {
            $new_data[1]['tingkat'] = 'Pekerja';
            $new_data[1]['jumlah_sangat_kurang'] = 0;
            $new_data[1]['jumlah_kurang'] = 0;
            $new_data[1]['jumlah_cukup'] = 0;
            $new_data[1]['jumlah_baik'] = 0;
            $new_data[1]['jumlah_sangat_baik'] = 0;
        }

        if ($getData3->isNotEmpty()) {
            $val = $getData3->toArray();

            $new_data[2]['tingkat'] = 'Haji';
            $new_data[2]['jumlah_sangat_kurang'] = $val[0]['jumlah_sangat_kurang'] ?? 0;
            $new_data[2]['jumlah_kurang'] = $val[0]['jumlah_kurang'] ?? 0;
            $new_data[2]['jumlah_cukup'] = $val[0]['jumlah_cukup'] ?? 0;
            $new_data[2]['jumlah_baik'] = $val[0]['jumlah_baik'] ?? 0;
            $new_data[2]['jumlah_sangat_baik'] = $val[0]['jumlah_sangat_baik'] ?? 0;
        } else {
            $new_data[2]['tingkat'] = 'Haji';
            $new_data[2]['jumlah_sangat_kurang'] = 0;
            $new_data[2]['jumlah_kurang'] = 0;
            $new_data[2]['jumlah_cukup'] = 0;
            $new_data[2]['jumlah_baik'] = 0;
            $new_data[2]['jumlah_sangat_baik'] = 0;
        }

        $r = array('success' => true, 'msg' => 'Data Tersedia', 'data' => $new_data);

        // dd($r);
        return $r;
    }

    public function getData_RekapKelga($data_params = array())
    {
        $puskesmas_id = $data_params['puskesmas_id'];
        $bulan = $data_params['bulan'];
        $tahun = $data_params['tahun'];

        $new_data = [
            'bina_hamil' => 0,
            'peserta_hamil' => 0,
            'bina_lansia' => 0,
            'peserta_lansia' => 0,
            'bina_masyarakat' => 0,
            'peserta_masyarakat' => 0,
        ];

        $getData1 = pkm_pembinaan_kesjaor::select(DB::raw("puskesmas_id, SUM( IFNULL(senam_hamil_kelompok, 0) ) AS senam_hamil_kelompok, SUM( IFNULL(senam_hamil_total, 0) ) AS senam_hamil_total, SUM( IFNULL(senam_lansia_kelompok, 0) ) AS senam_lansia_kelompok, SUM( IFNULL(senam_lansia_total, 0) ) AS senam_lansia_total"))
            ->where('puskesmas_id', $puskesmas_id)
            ->where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->whereNull('deleted_at')
            ->first();

        $getData2 = pkm_pembinaan_masyarakat::select(DB::raw("puskesmas_id, SUM(jumlah_kelompok_bina) AS jumlah_kelompok_bina, SUM(total_anggota) AS total_anggota"))
            ->where('puskesmas_id', $puskesmas_id)
            ->where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->whereNull('deleted_at')
            ->first();


        if ($getData1) {
            $new_data['bina_hamil'] = $getData1->senam_hamil_kelompok ?? 0;
            $new_data['peserta_hamil'] = $getData1->senam_hamil_total ?? 0;
            $new_data['bina_lansia'] = $getData1->senam_lansia_kelompok ?? 0;
            $new_data['peserta_lansia'] = $getData1->senam_lansia_total ?? 0;
        }

        if ($getData2) {
            $new_data['bina_masyarakat'] = $getData2->jumlah_kelompok_bina ?? 0;
            $new_data['peserta_masyarakat'] = $getData2->total_anggota ?? 0;
        }

        $r = array('success' => true, 'msg' => 'Data Tersedia', 'data' => $new_data);

        return $r;
    }

    public function get_DataSkrining($data_params = array())
    {
        $new_data = [];
        $provinsi_id = Auth::user()->provinsi_id;
        $kabupaten_id = Auth::user()->kabupaten_id;
        $puskesmas_id = Auth::user()->puskesmas_id;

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

        $where = [
            'id_puskesmas' => $puskesmas_id,
            // 'id_kabupaten'=>'169',
            'bulan' => $req_bulan,
            'tahun' => $req_tahun,
            'deleted_at' => null,
        ];
        // dd($where);

        $get_data = skrining_kesehatan_pasien::where($where)->get();

        if ($get_data->isNotEmpty()) {
            $new_data = $get_data->toArray();
        }

        return $new_data;
    }

    public function save_DataSkrining($data_params = array())
    {
        $id_provinsi = Auth::user()->provinsi_id;
        $id_kabupaten = Auth::user()->kabupaten_id;
        $user_id = Auth::user()->id;
        $id_puskesmas = Auth::user()->puskesmas_id;

        $nama = ucwords($data_params['nama_pasien']);
        $nama_tempat_kerja = ucwords($data_params['nama_tempat_kerja']);

        $data_save = $data_params;

        $data_save['id_provinsi'] = $id_provinsi;
        $data_save['id_kabupaten'] = $id_kabupaten;
        $data_save['id_puskesmas'] = $id_puskesmas;
        $data_save['created_by'] = $user_id;
        $data_save['nama_pasien'] = $nama;
        $data_save['nama_tempat_kerja'] = $nama_tempat_kerja;
        $data_save['created_at'] = date('Y-m-d H:i:s');
        // dd($data_save);

        $prosses_save = skrining_kesehatan_pasien::insert($data_save);

        if ($prosses_save != 0) {
            $is_save = true;
            $msg = "Data berhasil disimpan";
        } else {
            $is_save = false;
            $msg = "Data gagal disimpan";
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return $r;
    }
}


