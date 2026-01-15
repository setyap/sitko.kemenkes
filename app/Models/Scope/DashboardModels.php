<?php

namespace App\Models\Scope;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

use DB;
use Auth;
use App\Models\tb_pkm_kerja;
use App\Models\tb_pkm_olahraga;

class DashboardModels extends Model
{
    use HasFactory;


    function getDashboardOld($data_params = array())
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

        /*

         'nasional', 'provinsi', 'kotkab', 'puskesmas', 'ukk', 'gp2sp'

        */

        if ($scope == 'puskesmas') {
            $id_puskesmas = $data_params['puskesmas_id'];

            $txt_kesja_level = "Belum Memenuhi";
            $txt_kesjor_level = "Belum Memenuhi";

            // Kesja

            $kesja_perencanaan = 'Tidak';
            $kesja_Pengelola_program_kesehatan_kerja = 'Tidak';
            $kesja_jabfung = 'Tidak';
            $kesja_SOP = 'Tidak';
            $kesja_peta_identifikasi = 'Tidak';
            $kesja_jalur_tanda_evakuasi = 'Tidak';
            $kesja_ketersediaan_apar = 'Tidak';
            $kesja_simulasi_apar = 'Tidak';
            $kesja_pelayanan_penyakit_kerja = 'Tidak';
            $kesja_pelayanan_penyakit_kerja_petugas = 'Tidak';
            $kesja_deteksi_dini_penyakit = 'Tidak';
            $kesja_pembentukan_ukk = 'Tidak';
            $kesja_pembinaan_ukk = 'Tidak';
            $kesja_pendataan_perusahaan = 'Tidak';
            $kesja_pembinaan_perusahaan = 'Tidak';
            $kesja_peta_wilayah_kerja = 'Tidak';
            $kesja_peta_distribusi = 'Tidak';

            // Kesjor
            $kesjor_perencanaan = 'Tidak';
            $kesjor_peregangan = 'Tidak';
            $kesjor_senam_bersama = 'Tidak';
            $kesjor_pembinaan_kebjas_pegawai = 'Tidak';
            $kesjor_analisis_kebugaran = 'Tidak';
            $kesjor_latihan_fisik_bumil = 'Tidak';
            $kesjor_latihan_fisik_lansia = 'Tidak';
            $kesjor_pembinaan_kebjas_sekolah = 'Tidak';
            $kesjor_pembinaan_kebjas_haji = 'Tidak';
            $kesjor_pembinaan_kelompok_masyarakat = 'Tidak';
            $kesjor_pembinaan_kebjas_asn = 'Tidak';

            $pkm_kerja = tb_pkm_kerja::where('puskesmas_id', $id_puskesmas)
                ->where('tahun', $req_tahun)
                ->where('bulan', $req_month)
                ->first();

            $pkm_olahraga = tb_pkm_olahraga::where('puskesmas_id', $id_puskesmas)
                ->where('bulan', $req_month)
                ->where('tahun', $req_tahun)
                ->first();

            if ($pkm_kerja) {
                if ($pkm_kerja->level != 0) {
                    $txt_kesja_level = "Level " . $pkm_kerja->level;
                }

                $kesja_perencanaan = ($pkm_kerja->perencanaan ? 'Ada' : 'Tidak');
                $kesja_Pengelola_program_kesehatan_kerja = ($pkm_kerja->Pengelola_program_kesehatan_kerja ? 'Ada' : 'Tidak');
                $kesja_jabfung = ($pkm_kerja->jabfung ? 'Ada' : 'Tidak');
                $kesja_SOP = ($pkm_kerja->SOP ? 'Ada' : 'Tidak');
                $kesja_peta_identifikasi = ($pkm_kerja->peta_identifikasi ? 'Ada' : 'Tidak');
                $kesja_jalur_tanda_evakuasi = ($pkm_kerja->jalur_tanda_evakuasi ? 'Ada' : 'Tidak');
                $kesja_ketersediaan_apar = ($pkm_kerja->ketersediaan_apar ? 'Ada' : 'Tidak');
                $kesja_simulasi_apar = ($pkm_kerja->simulasi_apar ? 'Ada' : 'Tidak');
                $kesja_pelayanan_penyakit_kerja = ($pkm_kerja->pelayanan_penyakit_kerja ? 'Ada' : 'Tidak');
                $kesja_pelayanan_penyakit_kerja_petugas = ($pkm_kerja->pelayanan_penyakit_kerja_petugas ? 'Ada' : 'Tidak');
                $kesja_deteksi_dini_penyakit = ($pkm_kerja->deteksi_dini_penyakit ? 'Ada' : 'Tidak');
                $kesja_pembentukan_ukk = ($pkm_kerja->pembentukan_ukk ? 'Ada' : 'Tidak');
                $kesja_pembinaan_ukk = ($pkm_kerja->pembinaan_ukk ? 'Ada' : 'Tidak');
                $kesja_pendataan_perusahaan = ($pkm_kerja->pendataan_perusahaan ? 'Ada' : 'Tidak');
                $kesja_pembinaan_perusahaan = ($pkm_kerja->pembinaan_perusahaan ? 'Ada' : 'Tidak');
                $kesja_peta_wilayah_kerja = ($pkm_kerja->peta_wilayah_kerja ? 'Ada' : 'Tidak');
                $kesja_peta_distribusi = ($pkm_kerja->peta_distribusi ? 'Ada' : 'Tidak');
            }

            if ($pkm_olahraga) {
                if ($pkm_olahraga->level != 0) {
                    $txt_kesjor_level = "Level " . $pkm_olahraga->level;
                }

                $kesjor_perencanaan = ($pkm_olahraga->perencanaan == 1 ? 'Ada' : 'Tidak');
                $kesjor_peregangan = ($pkm_olahraga->peregangan == 1 ? 'Ada' : 'Tidak');
                $kesjor_senam_bersama = ($pkm_olahraga->senam_bersama == 1 ? 'Ada' : 'Tidak');
                $kesjor_pembinaan_kebjas_pegawai = ($pkm_olahraga->pembinaan_kebjas_pegawai == 1 ? 'Ada' : 'Tidak');
                $kesjor_analisis_kebugaran = ($pkm_olahraga->analisis_kebugaran == 1 ? 'Ada' : 'Tidak');
                $kesjor_latihan_fisik_bumil = ($pkm_olahraga->latihan_fisik_bumil == 1 ? 'Ada' : 'Tidak');
                $kesjor_latihan_fisik_lansia = ($pkm_olahraga->latihan_fisik_lansia == 1 ? 'Ada' : 'Tidak');
                $kesjor_pembinaan_kebjas_sekolah = ($pkm_olahraga->pembinaan_kebjas_sekolah == 1 ? 'Ada' : 'Tidak');
                $kesjor_pembinaan_kebjas_haji = ($pkm_olahraga->pembinaan_kebjas_haji == 1 ? 'Ada' : 'Tidak');
                $kesjor_pembinaan_kelompok_masyarakat = ($pkm_olahraga->pembinaan_kelompok_masyarakat == 1 ? 'Ada' : 'Tidak');
                $kesjor_pembinaan_kebjas_asn = ($pkm_olahraga->pembinaan_kebjas_asn == 1 ? 'Ada' : 'Tidak');
            }


            // Kesja
            $new_data['kesja']['perencanaan'] = $kesja_perencanaan;
            $new_data['kesja']['Pengelola_program_kesehatan_kerja'] = $kesja_Pengelola_program_kesehatan_kerja;
            $new_data['kesja']['jabfung'] = $kesja_jabfung;
            $new_data['kesja']['SOP'] = $kesja_SOP;
            $new_data['kesja']['peta_identifikasi'] = $kesja_peta_identifikasi;
            $new_data['kesja']['jalur_tanda_evakuasi'] = $kesja_jalur_tanda_evakuasi;
            $new_data['kesja']['ketersediaan_apar'] = $kesja_ketersediaan_apar;
            $new_data['kesja']['simulasi_apar'] = $kesja_simulasi_apar;
            $new_data['kesja']['pelayanan_penyakit_kerja'] = $kesja_pelayanan_penyakit_kerja;
            $new_data['kesja']['pelayanan_penyakit_kerja_petugas'] = $kesja_pelayanan_penyakit_kerja_petugas;
            $new_data['kesja']['deteksi_dini_penyakit'] = $kesja_deteksi_dini_penyakit;
            $new_data['kesja']['pembentukan_ukk'] = $kesja_pembentukan_ukk;
            $new_data['kesja']['pembinaan_ukk'] = $kesja_pembinaan_ukk;
            $new_data['kesja']['pendataan_perusahaan'] = $kesja_pendataan_perusahaan;
            $new_data['kesja']['pembinaan_perusahaan'] = $kesja_pembinaan_perusahaan;
            $new_data['kesja']['peta_wilayah_kerja'] = $kesja_peta_wilayah_kerja;
            $new_data['kesja']['peta_distribusi'] = $kesja_peta_distribusi;

            $new_data['kesja']['level'] = $txt_kesja_level;


            // Kesjor
            $new_data['kesjor']['perencanaan'] = $kesjor_perencanaan;
            $new_data['kesjor']['peregangan'] = $kesjor_peregangan;
            $new_data['kesjor']['senam_bersama'] = $kesjor_senam_bersama;
            $new_data['kesjor']['pembinaan_kebjas_pegawai'] = $kesjor_pembinaan_kebjas_pegawai;
            $new_data['kesjor']['analisis_kebugaran'] = $kesjor_analisis_kebugaran;
            $new_data['kesjor']['latihan_fisik_bumil'] = $kesjor_latihan_fisik_bumil;
            $new_data['kesjor']['latihan_fisik_lansia'] = $kesjor_latihan_fisik_lansia;
            $new_data['kesjor']['pembinaan_kebjas_sekolah'] = $kesjor_pembinaan_kebjas_sekolah;
            $new_data['kesjor']['pembinaan_kebjas_haji'] = $kesjor_pembinaan_kebjas_haji;
            $new_data['kesjor']['pembinaan_kelompok_masyarakat'] = $kesjor_pembinaan_kelompok_masyarakat;
            $new_data['kesjor']['pembinaan_kebjas_asn'] = $kesjor_pembinaan_kebjas_asn;

            $new_data['kesjor']['level'] = $txt_kesjor_level;
        }
        return $new_data;
    }

    function getDashboard($data_params = array())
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

        // if ($scope =='puskesmas') {
        $id_puskesmas = $data_params['puskesmas_id'];

        $txt_kesja_level = "Belum Memenuhi";
        $txt_kesjor_level = "Belum Memenuhi";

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

        $kesja = DB::table('tb_dashboard_kesja')->where('puskesmas_id', $id_puskesmas)->where('tahun', $req_tahun)
            ->where('bulan', $req_month)
            ->where('scope', $scope)
            ->first();

        $kesjaor = DB::table('tb_dashboard_kesjaor')->where('puskesmas_id', $id_puskesmas)->where('tahun', $req_tahun)
            ->where('bulan', $req_month)
            ->where('scope', $scope)
            ->first();

        if ($kesja) {
            if ($kesja->level != 0) {
                $txt_kesja_level = "Level " . $kesja->level;
            }

            $kesja_perencanaan = ($kesja->indikator_1 ? 'Ada' : 'Tidak');
            $kesja_pengelola_program = ($kesja->indikator_2 ? 'Ada' : 'Tidak');
            $kesja_jabfung = ($kesja->indikator_3 ? 'Ada' : 'Tidak');
            $kesja_sop = ($kesja->indikator_4 ? 'Ada' : 'Tidak');
            $kesja_peta_identifikasi = ($kesja->indikator_5 ? 'Ada' : 'Tidak');
            $kesja_jalur_tanda_evakuasi = ($kesja->indikator_6 ? 'Ada' : 'Tidak');
            $kesja_ketersediaan_apar = ($kesja->indikator_7 ? 'Ada' : 'Tidak');

            $kesja_pelayanan_penyakit_akibat_kerja = ($kesja->indikator_8 ? 'Ada' : 'Tidak');
            $kesja_deteksi_dini_penyakit = ($kesja->indikator_9 ? 'Ada' : 'Tidak');
            $kesja_pembentukan_ukk = ($kesja->indikator_10 ? 'Ada' : 'Tidak');
            $kesja_pembinaan_ukk = ($kesja->indikator_11 ? 'Ada' : 'Tidak');
            $kesja_pendataan_perusahaan = ($kesja->indikator_12 ? 'Ada' : 'Tidak');
            $kesja_pembinaan_perusahaan = ($kesja->indikator_13 ? 'Ada' : 'Tidak');
        }

        if ($kesjaor) {
            if ($kesjaor->level != 0) {
                $txt_kesjaor_level = "Level " . $kesjaor->level;
            }

            $kesjaor_perencanaan = ($kesjaor->indikator_1 ? 'Ada' : 'Tidak');
            $kesjaor_kegiatan_peningkatan_fisik = ($kesjaor->indikator_2 ? 'Ada' : 'Tidak');
            $kesjaor_pembinaan_kebugaran_jasmani = ($kesjaor->indikator_3 ? 'Ada' : 'Tidak');
            $kesjaor_pembinaan_kelompok_olahraga = ($kesjaor->indikator_4 ? 'Ada' : 'Tidak');
            $kesjaor_pelayanan_kesehatan_olahraga = ($kesjaor->indikator_5 ? 'Ada' : 'Tidak');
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

        $new_data['kesjor']['level'] = $txt_kesjor_level;
        // }

        return $new_data;
    }
}
