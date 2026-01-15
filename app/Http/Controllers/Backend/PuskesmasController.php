<?php

namespace App\Http\Controllers\Backend;

use App\Exports\scope\puskesmas\FisikPkmExport;
use App\Exports\scope\puskesmas\KebjasExport;
use App\Exports\scope\puskesmas\KelgaExport;
use App\Exports\scope\puskesmas\PelayananPakExport;
use App\Exports\scope\puskesmas\PelKesgaExport;
use App\Exports\scope\puskesmas\PembinaanKerjasExport;
use App\Exports\scope\puskesmas\PembinaanUkkExport;
use App\Exports\scope\puskesmas\SkriningPasienExport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use DB;
use Auth;
use App\Models\Scope\Puskesmas;
use App\Models\UserData;
use App\Models\Scope\DashboardModels;
use App\Models\Table\bina_perusahaan;
use App\Models\Table\data_dukung;
use App\Models\Table\icdx;
use App\Models\Table\pelayanan_kesorga;
use App\Models\Table\pembinaan_asn;
use App\Models\Table\pembinaan_haji;
use App\Models\Table\pembinaan_masyarakat;
use App\Models\Table\pkm_olahraga_eksternals;
use App\Models\Table\pkm_olahraga_internals;
use App\Models\Table\Ukk;
use App\Models\Wilayah\wil_kecamatan;
use Illuminate\Support\Arr;
use DataTables;
use File;
use PDF;
// use Maatwebsite\Excel\Excel;
use Maatwebsite\Excel\Facades\Excel;

class PuskesmasController extends Controller
{

    protected $id_puskesmas;
    protected $userDataClass;
    protected $prefix_DashTable;

    public function __construct()
    {
        $this->userDataClass = new UserData();
        $this->DashboardModels = new DashboardModels();
        $this->Puskesmas = new Puskesmas();
        $this->prefix_DashTable = "pkm_";
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->id_puskesmas = Auth::user()->puskesmas_id;
        // dd(Auth::user());

        $data_pkm = $this->userDataClass->getData_pkm($this->id_puskesmas);
        $tahun = $request->get('tahun');


        $dash_params = array(
            'tahun' =>  $tahun,
            'bulan' => '',
            'puskesmas_id' => $this->id_puskesmas,

        );

        // dd($dash_params);

        // $dashboard_data = $this->DashboardModels->getDashboard($dash_params);
        $dashboard_data = $this->Puskesmas->getDashboardPKM($dash_params);
        // $ukk_data = $this->Puskesmas->getDashboardPKM_ukk($dash_params);
        $pak_data = $this->Puskesmas->getDashboardPKM_pak($dash_params);
        $grafik_ukk_data = $this->Puskesmas->getDashboardPKM_grafik_ukk($dash_params);
        $grafik_usaha_data = $this->Puskesmas->getDashboardPKM_grafik_usaha($dash_params);
        // $grafik_sekolah_data = $this->Puskesmas->getDashboardPKM_grafik_kesjaor_sekolah($dash_params);
        $grafik_kebjas_data = $this->Puskesmas->getDashboardKebJas($dash_params);
        $kelompok_kesjaor_data = $this->Puskesmas->getDashboardPKM_bina_kelompok_kesjaor($dash_params);
        $pel_kesga_data = $this->Puskesmas->getDashboardPelKesGa($dash_params);
        $data_pkm_profile = DB::table('pkm_profiles')->where('puskesmas_id', $this->id_puskesmas)->first();

        $bina_haji = isset($data_pkm_profile->membina_calon_haji) ? $data_pkm_profile->membina_calon_haji : '0';

        // dd($grafik_ukk_data);
        // dd($grafik_usaha_data);
        // dd($grafik_sekolah_data);
        // dd($grafik_kebjas);
        // dd($kelompok_kesjaor_data);

        // dd("Puskesmas Index");

        $data_arr = [
            'pkm' => $data_pkm,
            'dashboard' => $dashboard_data,
            // 'ukk' => $ukk_data,
            'pak' => $pak_data,
            'grafik_ukk' => $grafik_ukk_data,
            'grafik_usaha' => $grafik_usaha_data,
            // 'grafik_sekolah' => $grafik_sekolah_data,
            'grafik_kebjas' => $grafik_kebjas_data,
            'kelompok_kesjaor' => $kelompok_kesjaor_data,
            'bina_haji' => $bina_haji,
            'grafik_pel_kesga' => $pel_kesga_data,
        ];

        return view('backend.scope.puskesmas.dashboard2', $data_arr);
    }

    public function entry_data(Request $request)
    {
        $this->id_puskesmas = Auth::user()->puskesmas_id;
        // dd(Auth::user());

        $data_pkm = $this->userDataClass->getData_pkm($this->id_puskesmas);
        $tahun = $request->get('tahun');

        $dash_params = array(
            'tahun' => $tahun,
            'puskesmas_id' => $this->id_puskesmas,

        );
        $dashboard_tahun = $this->Puskesmas->getDataTahunan($dash_params);
        $dashboard_bulan = $this->Puskesmas->getDataBulanan($dash_params);
        $data_pkm_profile = DB::table('pkm_profiles')->where('puskesmas_id', $this->id_puskesmas)->first();
        $data_icdx = icdx::get()->toArray();

        // dd("Puskesmas Index");

        $data_arr = [
            'pkm' => $data_pkm,
            'dashboard_tahunan' => $dashboard_tahun,
            'dashboard_bulanan' => $dashboard_bulan,
            'pkm_profile' => $data_pkm_profile,
            'icdx' => $data_icdx,

        ];
        // dd($data_arr);

        return view('backend.scope.puskesmas.entry_data', $data_arr);
    }

    public function skrining_kesehatan(Request $request)
    {
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');
        $data = $request->input();
        // dd($data);
        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
        );

        $data_skrining = $this->Puskesmas->get_DataSkrining($dash_params);

        $data_arr = [
            'data_skrining' => $data_skrining,
        ];

        // dd($data_skrining);
        return view('backend.scope.puskesmas.skrining_kesehatan',$data_arr);
        // return view('backend.scope.puskesmas.skrining_kesehatan');
    }

    public function saveSkriningKesehatan(Request $request)
    {
        $id_skrining = $request->input('id_skrining');

        $data = $request->input();
        // dd($data);

        if ($id_skrining==null) {
            $save = $this->Puskesmas->save_DataSkrining($data);
        } else {
            // $save = $this->Puskesmas->edit_DataSkrining($data);
        }

        // dd($save);

        return response()->json($save);
    }

    public function rekapSkriningPasien_pdf(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            'puskesmas_id' => $id_puskesmas,
        );

        $data_pkm = $this->userDataClass->getData_pkm($id_puskesmas);
        $data_skrining = $this->Puskesmas->get_DataSkrining($dash_params);
        $pkm = $data_pkm->nama_fasyankes;

        $data_arr = [
            'pkm' => $data_pkm,
            'data_skrining' => $data_skrining,
            'tahun' => $tahun,
            'bulan' => $bulan,
        ];
        // dd($data_arr);

        $pdf = PDF::loadview('backend.scope.puskesmas.skrining_kesehatan_pdf', $data_arr);

    	// return $pdf->download('laporan.pdf');
    	return $pdf->stream('Skrining Kesehatan Pasien_'.$pkm.'_'.$bulan.'-'.$tahun.'.pdf');
    }

    public function rekapSkriningPasien_excel(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $data_pkm = $this->userDataClass->getData_pkm($id_puskesmas);
        $pkm = $data_pkm->nama_fasyankes;
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

    	return Excel::download(new SkriningPasienExport($bulan,$tahun), 'Skrining Kesehatan Pasien_'.$pkm.'_'.$bulan.'-'.$tahun.'.xlsx');
    }

    public function profile()
    {
        $id_puskesmas = Auth::user()->puskesmas_id;
        $data_pkm = $this->userDataClass->getData_pkm($id_puskesmas);
        $id_kec = $data_pkm['id_kecamatan'];

        $data_kec = wil_kecamatan::where('id', $id_kec)->first();
        $data_pkm_profile = DB::table('pkm_profiles')->where('puskesmas_id', $id_puskesmas)->first();
        // Query Join pkm_profiles to m_puskesmas
        // SELECT a.id,a.kode_fasyankes, a.nama_fasyankes,a.alamat_fasyankes, b.membina_calon_haji, b.memiliki_peta_wilayah, b.memiliki_peta_wilayah,b.peta_wilayah_risiko_pk,b.jumlah_petugas FROM m_puskesmas AS a LEFT JOIN pkm_profiles AS b ON a.id = b.puskesmas_id WHERE a.kode_fasyankes = 1030012;

        $data_arr = [
            'pkm' => $data_pkm,
            'pkm_profile' => $data_pkm_profile,
            'kecamatan' => $data_kec,
        ];
        // dd($data_arr);

        return view('backend.scope.puskesmas.profile', $data_arr);
    }

    public function profile_Save(Request $request)
    {
        $user_id = Auth::user()->id;

        $kd_faskes = $request->input('kd_faskes');
        $id_kec = $request->input('kecamatan');
        $pop_pria = $request->input('populasi_pria');
        $pop_wanita = $request->input('populasi_wanita');
        $pop_produktif = $request->input('populasi_produktif');
        $jumlah_petugas = $request->input('jumlah_petugas');
        $calon_haji = $request->input('membina_calon_haji');
        $peta_wilayah = $request->input('memiliki_peta_wilayah');
        $risiko_pk = $request->input('peta_wilayah_risiko_pk');
        $tenaga_pak = $request->input('tenaga_pak');

        $dateTime = date("Y-m-d H:i:s");

        $kd_kec = wil_kecamatan::where('id', $id_kec)->first()->kode_kecamatan;

        $save_profile = [
            'membina_calon_haji' => $calon_haji,
            'memiliki_peta_wilayah' => $peta_wilayah,
            'peta_wilayah_risiko_pk' => $risiko_pk,
            'tenaga_pak' => $tenaga_pak,
            'jumlah_petugas' => $jumlah_petugas,
        ];

        $save_kecamatan = [
            'populasi_pria' => $pop_pria,
            'populasi_wanita' => $pop_wanita,
            'populasi_produktif' => $pop_produktif,
            'updated_by' => $user_id,
            'updated_at' => $dateTime,
        ];

        $save_pkm = [
            'id_kecamatan' => $id_kec,
            'kd_kecamatan' => $kd_kec,
            'updated_at' => $dateTime,
        ];

        $data_pkm = Puskesmas::where('kode_fasyankes', $kd_faskes)->first();
        $id_pkm = $data_pkm->id;

        DB::beginTransaction();

        try {
            if ($data_pkm->id_kecamatan != $id_kec) {
                DB::table('m_puskesmas')->where('kode_fasyankes', $kd_faskes)->update($save_pkm);
            }
            $data_profile = DB::table('pkm_profiles')->where('puskesmas_id', $id_pkm)->first();

            if ($data_profile) {
                $save_profile['updated_at']=$dateTime;
                DB::table('pkm_profiles')->where('puskesmas_id', $id_pkm)->update($save_profile);
            } else {
                $save_profile['puskesmas_id']=$id_pkm;
                $save_profile['created_at']=$dateTime;
                DB::table('pkm_profiles')->insert($save_profile);
            }

            DB::table('wil_kecamatan')->where('id', $id_kec)->update($save_kecamatan);

            DB::commit();

            $status              = 'alert';
            $msg                 = "Data Puskesmas Berhasil Disimpan.";
            $is_success          = true;

        } catch (\Throwable $th) {
            DB::rollback();

            $status              = 'alert';
            // $msg                 = "Data Puskesmas Gagal Disimpan";
            $msg                 = $th;
            $is_success          = false;
        }

        $r = array(
            'msg' => $msg,
            'success' => $is_success,
            // 'respon'=>
        );
        return response()->json($r);
    }

    public function laporan(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            'puskesmas_id' => $this->id_puskesmas,

        );
        $data_pkm_profile = DB::table('pkm_profiles')->where('puskesmas_id', $id_puskesmas)->first();

        $bina_haji = isset($data_pkm_profile->membina_calon_haji) ? $data_pkm_profile->membina_calon_haji : '0';
        $data_arr = [
            'bina_haji' => $bina_haji,
        ];

        return view('backend.scope.puskesmas.laporan', $data_arr);
        // return view('backend.scope.puskesmas.laporan');
        // return view('backend.parts.under_construction');
    }

    public function rekapPAK()
    {
        return view('backend.scope.puskesmas.rekapitulasi_data.pelayanan_pak');
    }

    public function rekapPAK_pdf(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            'puskesmas_id' => $id_puskesmas,
        );

        $data_pkm = $this->userDataClass->getData_pkm($id_puskesmas);
        $data = $this->Puskesmas->getData_RekapPAK($dash_params);
        $pkm = $data_pkm->nama_fasyankes;

        $data_arr = [
            'pkm' => $data_pkm,
            'pak' => $data,
            'tahun' => $tahun,
            'bulan' => $bulan,
        ];
        // dd($data_arr);

        $pdf = PDF::loadview('backend.scope.puskesmas.rekapitulasi_data.pelayanan_pak_pdf', $data_arr);

    	// return $pdf->download('laporan.pdf');
    	return $pdf->stream('PAK_'.$pkm.'_'.$bulan.'-'.$tahun.'.pdf');
    }

    public function rekapPAK_excel(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $data_pkm = $this->userDataClass->getData_pkm($id_puskesmas);
        $pkm = $data_pkm->nama_fasyankes;
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

    	return Excel::download(new PelayananPakExport($bulan,$tahun), 'PAK_'.$pkm.'_'.$bulan.'-'.$tahun.'.xlsx');
    }

    public function rekapUKK()
    {
        return view('backend.scope.puskesmas.rekapitulasi_data.pembinaan_ukk');
    }

    public function rekapUKK_pdf(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            'puskesmas_id' => $id_puskesmas,
        );

        $data_pkm = $this->userDataClass->getData_pkm($id_puskesmas);
        $data = $this->Puskesmas->getData_RekapUKK($dash_params);
        $pkm = $data_pkm->nama_fasyankes;

        $data_arr = [
            'pkm' => $data_pkm,
            'pak' => $data,
            'tahun' => $tahun,
            'bulan' => $bulan,
        ];
        // dd($data_arr);

        $pdf = PDF::loadview('backend.scope.puskesmas.rekapitulasi_data.pembinaan_ukk_pdf', $data_arr);

    	// return $pdf->download('laporan.pdf');
    	return $pdf->stream('UKK_'.$pkm.'_'.$bulan.'-'.$tahun.'.pdf');
    }

    public function rekapUKK_excel(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $data_pkm = $this->userDataClass->getData_pkm($id_puskesmas);
        $pkm = $data_pkm->nama_fasyankes;
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

    	// return Excel::download(new PembinaanUkkExport($bulan,$tahun), 'UKK_'.$pkm.'_'.$bulan.'-'.$tahun.'.xlsx');
    	return Excel::download(new PembinaanUkkExport($bulan,$tahun), 'UKK_'.$pkm.'-'.$tahun.'.xlsx');
    }

    public function rekapKerjas()
    {
        return view('backend.scope.puskesmas.rekapitulasi_data.pembinaan_kerjas');
    }

    public function rekapKerjas_pdf(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            'puskesmas_id' => $id_puskesmas,
        );

        $data_pkm = $this->userDataClass->getData_pkm($id_puskesmas);
        $data = $this->Puskesmas->getData_RekapKerjas($dash_params);
        $pkm = $data_pkm->nama_fasyankes;

        $data_arr = [
            'pkm' => $data_pkm,
            'pak' => $data,
            'tahun' => $tahun,
            'bulan' => $bulan,
        ];
        // dd($data_arr);

        $pdf = PDF::loadview('backend.scope.puskesmas.rekapitulasi_data.pembinaan_kerjas_pdf', $data_arr);

    	// return $pdf->download('laporan.pdf');
    	return $pdf->stream('Perusahaan_'.$pkm.'_'.$bulan.'-'.$tahun.'.pdf');
    }

    public function rekapKerjas_excel(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $data_pkm = $this->userDataClass->getData_pkm($id_puskesmas);
        $pkm = $data_pkm->nama_fasyankes;
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

    	return Excel::download(new PembinaanKerjasExport($bulan,$tahun), 'Perusahaan_'.$pkm.'_'.$bulan.'-'.$tahun.'.xlsx');
    }

    public function rekapFisikPKM()
    {
        return view('backend.scope.puskesmas.rekapitulasi_data.fisik_pkm');
    }

    public function rekapFisikPKM_pdf(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

        $data_pkm = $this->userDataClass->getData_pkm($id_puskesmas);
        $pkm = $data_pkm->nama_fasyankes;

        $where =[
            'puskesmas_id' => $id_puskesmas,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        $select = [
            'tahun',
            'bulan',
            'peregangan_type',
            'peregangan_jumlah_peserta',
            'peregangan_total_pegawai',
            'senam_type',
            'senam_jumlah_peserta',
            'bina_ukur_satukali',
            'bina_ukur_duakali',
            'bina_ukur_tigakali',
            'bina_ukur_empatkali',
        ];

        $get_data = pkm_olahraga_internals::select($select)->where($where)->get()->first();

        if ($get_data) {
            $data['senam_type'] = $get_data->senam_type;
            $data['peregangan_type'] = $get_data->peregangan_type ?? 0;
            $data['peregangan_jumlah_peserta'] = $get_data->peregangan_jumlah_peserta ?? 0;
            $data['peregangan_total_pegawai'] = $get_data->peregangan_total_pegawai ?? 0;
            $data['senam_jumlah_peserta'] = $get_data->senam_jumlah_peserta ?? 0;
            $data['bina_ukur_satukali'] = $get_data->bina_ukur_satukali ?? 0;
            $data['bina_ukur_duakali'] = $get_data->bina_ukur_duakali ?? 0;
            $data['bina_ukur_tigakali'] = $get_data->bina_ukur_tigakali ?? 0;
            $data['bina_ukur_empatkali'] = $get_data->bina_ukur_empatkali ?? 0;
            $data['bina_ukur_empatkali'] = $get_data->bina_ukur_empatkali ?? 0;
        } else {
            $data =[
            ];
        }

        $data_arr = [
            'pkm' => $data_pkm,
            'pak' => $data,
            'tahun' => $tahun,
            'bulan' => $bulan,
        ];
        // dd($data_arr);

        $pdf = PDF::loadview('backend.scope.puskesmas.rekapitulasi_data.fisik_pkm_pdf', $data_arr);

    	// return $pdf->download('laporan.pdf');
    	return $pdf->stream('Aktivitas Fisik_'.$pkm.'_'.$bulan.'-'.$tahun.'.pdf');
    }

    public function rekapFisikPKM_excel(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $data_pkm = $this->userDataClass->getData_pkm($id_puskesmas);
        $pkm = $data_pkm->nama_fasyankes;
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

    	return Excel::download(new FisikPkmExport($bulan,$tahun), 'Aktivitas Fisik_'.$pkm.'_'.$bulan.'-'.$tahun.'.xlsx');
    }

    public function rekapKebjas()
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $data_pkm_profile = DB::table('pkm_profiles')->where('puskesmas_id', $id_puskesmas)->first();

        $bina_haji = isset($data_pkm_profile->membina_calon_haji) ? $data_pkm_profile->membina_calon_haji : '0';
        $data_arr = [
            'bina_haji' => $bina_haji,
        ];

        return view('backend.scope.puskesmas.rekapitulasi_data.kebjas',$data_arr);
    }

    public function rekapKebjas_pdf(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            'puskesmas_id' => $id_puskesmas,
        );

        $data_pkm_profile = DB::table('pkm_profiles')->where('puskesmas_id', $id_puskesmas)->first();
        $data_pkm = $this->userDataClass->getData_pkm($id_puskesmas);
        $data = $this->Puskesmas->getData_RekapKebjas($dash_params);
        $pkm = $data_pkm->nama_fasyankes;

        $bina_haji = isset($data_pkm_profile->membina_calon_haji) ? $data_pkm_profile->membina_calon_haji : '0';

        $data_arr = [
            'pkm' => $data_pkm,
            'pak' => $data,
            'tahun' => $tahun,
            'bulan' => $bulan,
            'bina_haji' => $bina_haji,
        ];
        // dd($data_arr);

        $pdf = PDF::loadview('backend.scope.puskesmas.rekapitulasi_data.kebjas_pdf', $data_arr);

    	// return $pdf->download('laporan.pdf');
    	return $pdf->stream('Kebugaran Jasmani_'.$pkm.'_'.$bulan.'-'.$tahun.'.pdf');
    }

    public function rekapKebjas_excel(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $data_pkm = $this->userDataClass->getData_pkm($id_puskesmas);
        $pkm = $data_pkm->nama_fasyankes;
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

    	return Excel::download(new KebjasExport($bulan,$tahun), 'Kebugaran Jasmani_'.$pkm.'_'.$bulan.'-'.$tahun.'.xlsx');
    }

    public function rekapKelga()
    {
        return view('backend.scope.puskesmas.rekapitulasi_data.kelga');
    }

    public function rekapKelga_pdf(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            'puskesmas_id' => $id_puskesmas,
        );

        $data_pkm = $this->userDataClass->getData_pkm($id_puskesmas);
        $data = $this->Puskesmas->getData_RekapKelga($dash_params);
        $pkm = $data_pkm->nama_fasyankes;

        $data_arr = [
            'pkm' => $data_pkm,
            'pak' => $data,
            'tahun' => $tahun,
            'bulan' => $bulan,
        ];
        // dd($data_arr);

        $pdf = PDF::loadview('backend.scope.puskesmas.rekapitulasi_data.kelga_pdf', $data_arr);

    	// return $pdf->download('laporan.pdf');
    	return $pdf->stream('Kelompok Olahraga_'.$pkm.'_'.$bulan.'-'.$tahun.'.pdf');
    }

    public function rekapKelga_excel(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $data_pkm = $this->userDataClass->getData_pkm($id_puskesmas);
        $pkm = $data_pkm->nama_fasyankes;
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

    	return Excel::download(new KelgaExport($bulan,$tahun), 'Kelompok Olahraga_'.$pkm.'_'.$bulan.'-'.$tahun.'.xlsx');
    }

    public function rekapPelKesga()
    {
        return view('backend.scope.puskesmas.rekapitulasi_data.pelkesga');
    }

    public function rekapPelKesga_pdf(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

        $data_pkm = $this->userDataClass->getData_pkm($id_puskesmas);
        $pkm = $data_pkm->nama_fasyankes;

        $new_data = [
            'cidera_olahraga' => 0,
            'edukasi_bbtt' => 0,
        ];

        $where =[
            'puskesmas_id' => $id_puskesmas,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        $select = [
            'bulan',
            'tahun',
            'cidera_olahraga',
            'edukasi_bbtt',
        ];

        $get_data = pelayanan_kesorga::select($select)->where($where)->get()->first();

        // dd($get_data->first());
        if ($get_data) {
            $new_data['cidera_olahraga'] = $get_data->cidera_olahraga ?? 0;
            $new_data['edukasi_bbtt'] = $get_data->edukasi_bbtt ?? 0;
        }

        $data_arr = [
            'pkm' => $data_pkm,
            'pak' => $new_data,
            'tahun' => $tahun,
            'bulan' => $bulan,
        ];
        // dd($data_arr);

        $pdf = PDF::loadview('backend.scope.puskesmas.rekapitulasi_data.pelkesga_pdf', $data_arr);

    	// return $pdf->download('laporan.pdf');
    	return $pdf->stream('Kesehatan Olahraga_'.$pkm.'_'.$bulan.'-'.$tahun.'.pdf');
    }

    public function rekapPelKesga_excel(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $data_pkm = $this->userDataClass->getData_pkm($id_puskesmas);
        $pkm = $data_pkm->nama_fasyankes;
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

    	return Excel::download(new PelKesgaExport($bulan,$tahun), 'Kesehatan Olahraga_'.$pkm.'_'.$bulan.'-'.$tahun.'.xlsx');
    }

    public function getRekapPAK(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            'puskesmas_id' => $id_puskesmas,
        );

        $data = $this->Puskesmas->getData_RekapPAK($dash_params);
        return response()->json($data);
    }

    public function getRekapUKK(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            'puskesmas_id' => $id_puskesmas,
        );

        $data = $this->Puskesmas->getData_RekapUKK($dash_params);
        return response()->json($data);
    }

    public function getRekapKerjas(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            'puskesmas_id' => $id_puskesmas,
        );

        $data = $this->Puskesmas->getData_RekapKerjas($dash_params);
        return response()->json($data);
    }

    public function getRekapFisik(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');

        $where =[
            'puskesmas_id' => $id_puskesmas,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        // $select = [
        //     'tahuna',
        //     'bulan',
        //     'peregangan_type',
        //     'peregangan_jumlah_peserta',
        //     'peregangan_total_pegawai',
        //     'senam_type',
        //     'senam_jumlah_peserta',
        //     'bina_ukur_satukali',
        //     'bina_ukur_duakali',
        //     'bina_ukur_tigakali',
        //     'bina_ukur_empatkali',
        // ];

        $select = [
            'tahun',
            'bulan',
            'peregangan_type',
            'senam_type',
            'bugar_kurang_sekali',
            'bugar_kurang',
            'bugar_cukup',
            'bugar_baik',
            'bugar_sangat_baik',
            'bugar_total',
        ];

        $get_data = pkm_olahraga_internals::select($select)->where($where)->get()->first();

        // dd($get_data->first());
        if ($get_data) {
            $is_success = true;
            $msg = 'Data Tersedia';
            $data = $get_data;
            $data['peregangan_jumlah_peserta'] = $get_data->peregangan_jumlah_peserta ?? 0;
            $data['peregangan_total_pegawai'] = $get_data->peregangan_total_pegawai ?? 0;
            $data['senam_jumlah_peserta'] = $get_data->senam_jumlah_peserta ?? 0;
            $data['bugar_kurang_sekali'] = $get_data->bugar_kurang_sekali ?? 0;
            $data['bugar_kurang'] = $get_data->bugar_kurang ?? 0;
            $data['bugar_cukup'] = $get_data->bugar_cukup ?? 0;
            $data['bugar_baik'] = $get_data->bugar_baik ?? 0;
            $data['bugar_total'] = $get_data->bugar_total ?? 0;
        } else {
            $is_success = true;
            $msg = 'Data Tidak Tersedia';
            $data =[
            ];
        }

        $r = array('success' => $is_success, 'msg' => $msg,'data'=>$data);
        // dd($r);
        return response()->json($r);
    }

    public function getRekapKebjas(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            'puskesmas_id' => $id_puskesmas,
        );

        $data = $this->Puskesmas->getData_RekapKebjas($dash_params);
        return response()->json($data);
    }

    public function getRekapKelga(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            'puskesmas_id' => $id_puskesmas,
        );

        $data = $this->Puskesmas->getData_RekapKelga($dash_params);
        return response()->json($data);
    }

    public function getrekapPelKesga(Request $request)
    {
        $data = [];
        $id_puskesmas = Auth::user()->puskesmas_id;

        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');

        $new_data = [
            'cidera_olahraga' => 0,
            'edukasi_bbtt' => 0,
        ];

        $where =[
            'puskesmas_id' => $id_puskesmas,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        $select = [
            'bulan',
            'tahun',
            'cidera_olahraga',
            'edukasi_bbtt',
        ];

        $get_data = pelayanan_kesorga::select($select)->where($where)->get()->first();

        // dd($get_data->first());
        if ($get_data) {
            $new_data['cidera_olahraga'] = $get_data->cidera_olahraga ?? 0;
            $new_data['edukasi_bbtt'] = $get_data->edukasi_bbtt ?? 0;
        }

        $r = array('success' => true, 'msg' => 'Data Tersedia','data'=>$new_data);
        // dd($r);
        return response()->json($r);
    }

    public function save_Tahunan(Request $request)
    {
        $provinsi_id = Auth::user()->provinsi_id;
        $kabupaten_id = Auth::user()->kabupaten_id;
        $puskesmas_id = Auth::user()->puskesmas_id;
        $user_id = Auth::user()->id;

        $indikator = $request->input('indikator');
        $data = $request->input('data_indikator');
        $tahun = $request->input('tahun');
        $reff_Data = $request->input('reff_indikator');
        $type_data = $request->input('type_indikator');

        $expIndikator = explode('_', $indikator);

        $id_variabel = $expIndikator[0];
        $id_unit = $expIndikator[1];
        // $periode = $expIndikator[2];

        $txt_variabel = 'variabel_' . $id_variabel;

        $dash_params = array(
            'provinsi_id' => $provinsi_id,
            'kabupaten_id' => $kabupaten_id,
            'puskesmas_id' => $puskesmas_id,
            'user_id' => $user_id,
            'tahun' => $tahun,

            'variabel' => $txt_variabel,

            'data' => $data,
        );

        $reff_variabel = array("2", "3");

        if (in_array($id_variabel, $reff_variabel)) {
            $save1 = $this->Puskesmas->saveTahunan($dash_params, true);
            if ($save1['success']) {
                $id_tr_indikator = $save1['id_tr_indikator'];
                $dash_paramsReff = [
                    'id_entry' => $id_tr_indikator,
                    'variabel' => $txt_variabel,
                    'data_serr' => $reff_Data,
                    'type' => $type_data,
                    'user_id' => $user_id,
                ];

                $save = $this->Puskesmas->saveTahunanDetail($dash_paramsReff);
            }
        } else {
            $save = $this->Puskesmas->saveTahunan($dash_params);
        }

        return response()->json($save);
    }

    public function save_Bulanan(Request $request)
    {
        $provinsi_id = Auth::user()->provinsi_id;
        $kabupaten_id = Auth::user()->kabupaten_id;
        $puskesmas_id = Auth::user()->puskesmas_id;
        $user_id = Auth::user()->id;

        $indikator = $request->input('indikator');
        $data = $request->input('data_indikator');
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');
        $reff_Data = $request->input('reff_indikator');
        $type_data = $request->input('type_indikator');

        $expIndikator = explode('_', $indikator);

        $id_variabel = $expIndikator[0];
        $id_unit = $expIndikator[1];

        $txt_variabel = 'variabel_' . $id_variabel;

        $dash_params = array(
            'provinsi_id' => $provinsi_id,
            'kabupaten_id' => $kabupaten_id,
            'puskesmas_id' => $puskesmas_id,
            'user_id' => $user_id,
            'bulan' => $bulan,
            'tahun' => $tahun,

            'variabel' => $txt_variabel,

            'data' => $data,
        );

        $reff_variabel = array("2");

        // if (in_array($id_variabel, $reff_variabel)) {
            $save = $this->Puskesmas->saveBulanan($dash_params);
        // } else {
        //     $save = array('success' => false, 'msg' => 'Masih Dalam Pengembangan');
        // }

        return response()->json($save);
    }

    public function getDataVariabel(Request $request)
    {
        /* post indikator = 3_2

        3 = kolom indikator ke 1/n, ex: pkm_indikator_1
        2 = periode tahunan/bulanan. 1=tahun, 2=bulan

        */

        $puskesmas_id = Auth::user()->puskesmas_id;
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');
        $indikator = $request->input('indikator');

        $expIndikator = explode('_', $indikator);

        $id_variabel = $expIndikator[0];
        $periode = $expIndikator[1];

        $txt_variabel = 'variabel_' . $id_variabel;

        $dash_params = array(
            'id_puskesmas' => $puskesmas_id,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'id_variabel' => $id_variabel,
            'txt_variabel' => $txt_variabel,
        );

        if ($periode == 1) {
            $data = $this->Puskesmas->getIndikatorTahunan($dash_params);
        } else if ($periode == 2) {
            $data = $this->Puskesmas->getIndikatorBulanan($dash_params);
        }

        return response()->json($data);
    }

    public function get_list_ukk(Request $request)
    {
        $tahun = $request->get('tahun');
        $this->id_puskesmas = Auth::user()->puskesmas_id;

        $dash_params = array(
            'tahun' =>  $tahun,
            'puskesmas_id' => $this->id_puskesmas,

        );

        // dd($dash_params);

        $ukk_data = $this->Puskesmas->getDashboardPKM_ukk($dash_params, true);
        // dd($ukk_data);

        if ($request->ajax()) {

            return Datatables::of($ukk_data)->addIndexColumn()
                // ->addColumn('action', function($row){
                //     $btn = '<a href="javascript:void(0)" class="btn btn-primary btn-sm">View</a>';
                //     return $btn;
                // })
                // ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function get_UKK_PKM(Request $request)
    {
        $puskesmas_id = Auth::user()->puskesmas_id;
        $bulan = $request->get('bulan');
        $tahun = $request->get('tahun');

        $dash_params = array(
            'puskesmas_id' => $puskesmas_id,
            'bulan' => $bulan,
            'tahun' => $tahun,

        );

        $ukk = $this->Puskesmas->getUKK_PKM($dash_params);

        // dd($ukk);
        if ($request->ajax()) {

            return Datatables::of($ukk)->addIndexColumn()
                ->addColumn('pembinaan_act', function($row){

                    if ($row->pembinaan==1) {
                        $btn = '<input class="form-check-input" type="checkbox" id="cb_ukk_'.$row->id.'" onchange="conf('.$row->id.',\''.$row->nama_ukk.'\')" checked></input>';
                    } else{
                        $btn = '<input class="form-check-input" type="checkbox" id="cb_ukk_'.$row->id.'" onchange="conf('.$row->id.',\''.$row->nama_ukk.'\')"></input>';
                    }
                    return $btn;
                })
                ->addColumn('action', function($row){
                    $btn = '<a href="javascript:void(0)" class="btn btn-primary btn-sm" onclick="edit_ukk('.$row->id.');" >Edit</a>';
                    $btn = $btn.'<a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="del_ukk('.$row->id.',\''.$row->nama_ukk.'\')">Delete</a>';
                    return $btn;
                })
                ->rawColumns(['pembinaan_act','action'])
                ->make(true);
        }

    }

    public function save_UKK(Request $request)
    {
        $provinsi_id = Auth::user()->provinsi_id;
        $kabupaten_id = Auth::user()->kabupaten_id;
        $puskesmas_id = Auth::user()->puskesmas_id;
        $user_id = Auth::user()->id;

        $id_ukk = $request->input('id_ukk');
        $nama_ukk = $request->input('nama_ukk');
        $kecamatan_id = $request->input('kecamatan_id');
        $alamat = $request->input('alamat');
        $sektor_jenis_usaha = $request->input('sektor_jenis_usaha');
        $jumlah_anggota = $request->input('jumlah_anggota');
        $jumlah_kader = $request->input('jumlah_kader');
        $potensi_risiko = $request->input('potensi_risiko');
        $tanggal_pembentukan = $request->input('tanggal_pembentukan');

        $data_params=[
            'id_ukk' => $id_ukk,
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
        ];
        // dd($data_params);


        if ($id_ukk == null) {
            $save = $this->Puskesmas->saveUKK($data_params);
        } else{
            $save = $this->Puskesmas->editUKK($data_params);
        }

        return response()->json($save);
    }

    public function delete_UKK(Request $request)
    {
        $id_ukk = $request->input('id_ukk');

        $where =[
            'id' => $id_ukk,
        ];

        $dataUpdate = [
            'deleted_at' => date('Y-m-d H:i:s'),
        ];

        $upd = Ukk::where($where)->update($dataUpdate);

        if ($upd != 0) {
            $is_save = true;
            $msg = "Data berhasil dihapus";
        } else {
            $is_save = false;
            $msg = "Data gagal dihapus";
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return response()->json($r);
    }

    public function get_UKK_byid(Request $request)
    {
        $id_ukk = $request->input('id_ukk');
        $where =[
            'id' => $id_ukk,
        ];

        $getData = Ukk::where($where)->first();
        if ($getData) {
            $is_success = true;
            $msg = 'Data Tersedia';
            $data = $getData;
        } else {
            $is_success = false;
            $msg = 'Data Tidak Tersedia';
            $data = [];
        }

        $r = array('success' => $is_success, 'msg' => $msg, 'data' => $data);

        // dd($r);
        return $r;

    }

    public function save_PAK(Request $request)
    {
        $provinsi_id = Auth::user()->provinsi_id;
        $kabupaten_id = Auth::user()->kabupaten_id;
        $puskesmas_id = Auth::user()->puskesmas_id;
        $user_id = Auth::user()->id;

        $indikator = $request->input('indikator');
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');

        $icdx_pak = $request->input('icdx_pak');
        $jumlah_total_pak = $request->input('jumlah_total_pak');
        $jumlah_terduga_total_pak = $request->input('jumlah_terduga_total_pak');
        $jumlah_rujuk_total_pak = $request->input('jumlah_rujuk_total_pak');

        $expIndikator = explode('_', $indikator);

        $id_variabel = $expIndikator[0];

        $txt_variabel = 'variabel_' . $id_variabel;

        $data_params = array(
            'provinsi_id' => $provinsi_id,
            'kabupaten_id' => $kabupaten_id,
            'puskesmas_id' => $puskesmas_id,
            'user_id' => $user_id,
            'bulan' => $bulan,
            'tahun' => $tahun,

            'variabel' => $txt_variabel,

            'data' => 1,
        );

        $data_pak = array(
            'puskesmas_id' => $puskesmas_id,
            'bulan' => $bulan,
            'tahun' => $tahun,

            'icdx_pak' => $icdx_pak,
            'jumlah_total_pak' => $jumlah_total_pak,
            'jumlah_terduga_total_pak' => $jumlah_terduga_total_pak,
            'jumlah_rujuk_total_pak' => $jumlah_rujuk_total_pak,
        );


        $save_pak = $this->Puskesmas->save_PAK($data_pak);

        if ($save_pak) {
            $save = $this->Puskesmas->saveBulanan($data_params);
        }

        return response()->json($save);
    }

    public function getdataPAK(Request $request)
    {
        $puskesmas_id = Auth::user()->puskesmas_id;
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');

        $data_param = array(
            'puskesmas_id' => $puskesmas_id,
            'bulan' => $bulan,
            'tahun' => $tahun,
        );
        $data = $this->Puskesmas->get_DataPAK($data_param);

        // dd($data);
        return response()->json($data);
    }

    public function save_Pembinaan_UKK(Request $request)
    {
        $user_id = Auth::user()->id;

        $id_ukk = $request->input('id_ukk');
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');
        $value = $request->input('value');

        $data_params = [
            'id_ukk'=>$id_ukk,
            'bulan'=>$bulan,
            'tahun'=>$tahun,
            'user_id'=>$user_id,
            'value'=>$value,
        ];

        $save = $this->Puskesmas->savePembUKK($data_params);
        // dd($save);
        return response()->json($save);
    }

    public function get_Perusahaan_PKM(Request $request)
    {
        $puskesmas_id = Auth::user()->puskesmas_id;
        $bulan = $request->get('bulan');
        $tahun = $request->get('tahun');

        $dash_params = array(
            'puskesmas_id' => $puskesmas_id,
            'bulan' => $bulan,
            'tahun' => $tahun,

        );

        $bina_kerja = $this->Puskesmas->getPerusahaan_PKM($dash_params, true);

        // dd($ukk);
        if ($request->ajax()) {

            return Datatables::of($bina_kerja)->addIndexColumn()
                ->addColumn('pembinaan_act', function($row){

                    if ($row->pembinaan==1) {
                        // $btn = '<input class="form-check-input" type="checkbox" id="cb_ukk_'.$row->id.'" onchange="conf('.$row->id.',\''.$row->nama.'\')" checked></input>';
                        $btn = '<a href="javascript:void(0)" class="btn btn-success btn-sm" onclick="pembinaan('.$row->id.');" ><i class="fa fa-check-circle" aria-hidden="true"></i></a>';
                    } else{
                        // $btn = '<input class="form-check-input" type="checkbox" id="cb_ukk_'.$row->id.'" onchange="conf('.$row->id.',\''.$row->nama.'\')"></input>';
                        $btn = '<a href="javascript:void(0)" class="btn btn-light btn-sm" onclick="pembinaan('.$row->id.');" ><i class="fa fa-times-circle" aria-hidden="true"></i></a>';
                    }
                    return $btn;
                })
                ->addColumn('action', function($row){
                    $btn = '<a href="javascript:void(0)" class="btn btn-primary btn-sm" onclick="edit_perusahaan('.$row->id.');" >Edit</a>';
                    $btn = $btn.'<a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="del_perusahaan('.$row->id.',\''.$row->nama.'\')">Delete</a>';
                    return $btn;
                })
                ->rawColumns(['pembinaan_act','action'])
                ->make(true);
        }
    }

    public function get_bina_Kerja(Request $request)
    {
        $is_success = false;
        $msg = 'Data Tidak Tersedia';
        $data = [];
        $tipe_id = $request->input('tipe_id');
        $tahun = $request->input('tahun');
        // $tahun = 2022;

        $where =[
            'tipe_id' => $tipe_id,
            'tahun' => $tahun,
        ];

        $data_bina = DB::table('upaya_kesehatan_kerjas')->where($where)->get();
        // $data_gp2sp = bina_perusahaan::where('id',$tipe_id)->get()->first();

        // dd($data_bina);

        if ($data_bina->isNotEmpty()) {
            $is_success = true;
            $msg = 'Data Tersedia';
            $data = $data_bina->first();
            // $data->gp2sp = $data_gp2sp['laksanakan_gp2sp'];
        } else {
            $is_success = true;
            $msg = 'Data Tersedia';
            $data =[
                // 'gp2sp' => $data_gp2sp['laksanakan_gp2sp'],
            ];
        }

        $r = array('success' => $is_success, 'msg' => $msg,'data'=>$data);
        // dd($r);
        return response()->json($r);
    }

    public function save_bina_kerja(Request $request)
    {
        $user_id = Auth::user()->id;

        $id_bina_kerja = $request->input('id_bina_kerja');
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');

        $pelaksanaan5r = $request->input('pelaksanaan5r');
        $pengetahuan_kesehatan = $request->input('pengetahuan_kesehatan');
        $kespro = $request->input('kespro');
        $ruang_asi = $request->input('ruang_asi');
        $perilaku_sehat = $request->input('perilaku_sehat');
        $gizi_pekerja = $request->input('gizi_pekerja');
        $k3 = $request->input('k3');
        $identifikasi_bahaya = $request->input('identifikasi_bahaya');
        $penyediaan_apd = $request->input('penyediaan_apd');
        $periksa_berkala = $request->input('periksa_berkala');
        $periksa_bugar = $request->input('periksa_bugar');
        $dll = $request->input('dll');
        // $gp2sp = $request->input('gp2sp');

        $data_params = [
            'user_id'=>$user_id,
            'id_bina_kerja'=>$id_bina_kerja,
            'bulan'=>$bulan,
            'tahun'=>$tahun,
            'pelaksanaan5r'=>$pelaksanaan5r,
            'pengetahuan_kesehatan'=>$pengetahuan_kesehatan,
            'kespro'=>$kespro,
            'ruang_asi'=>$ruang_asi,
            'perilaku_sehat'=>$perilaku_sehat,
            'gizi_pekerja'=>$gizi_pekerja,
            'k3'=>$k3,
            'identifikasi_bahaya'=>$identifikasi_bahaya,
            'penyediaan_apd'=>$penyediaan_apd,
            'periksa_berkala'=>$periksa_berkala,
            'periksa_bugar'=>$periksa_bugar,
            'dll'=>$dll,
            // 'gp2sp'=>$gp2sp,
        ];

        // dd($data_params);

        $save = $this->Puskesmas->savePembPerusahaan($data_params);

        return response()->json($save);
    }

    public function get_Perusahaan_byId(Request $request)
    {
        $id = $request->input('id');
        $where =[
            'id' => $id,
        ];

        $getData = bina_perusahaan::where($where)->first();
        if ($getData) {
            $is_success = true;
            $msg = 'Data Tersedia';
            $data = $getData;
        } else {
            $is_success = false;
            $msg = 'Data Tidak Tersedia';
            $data = [];
        }

        $r = array('success' => $is_success, 'msg' => $msg, 'data' => $data);

        // dd($r);
        return $r;
    }

    public function save_Perusahaan(Request $request)
    {
        $puskesmas_id = Auth::user()->puskesmas_id;
        $user_id = Auth::user()->id;

        $id_perusahaan = $request->input('id_perusahaan');
        $nama = $request->input('nama');
        $alamat = $request->input('alamat');
        $jenis = $request->input('jenis_perusahaan');
        $jumlah_pekerja = $request->input('jumlah_pekerja');
        $jumlah_pekerja_perempuan = $request->input('jumlah_pekerja_perempuan');
        $jumlah_bina = $request->input('jumlah_bina_perusahaan');
        $total_perusahaan = $request->input('total_perusahaan');
        $gp2sp = $request->input('gp2sp');


        $data_params=[
            'id_perusahaan' => $id_perusahaan,
            'nama' => $nama,
            'alamat' => $alamat,
            'jenis' => $jenis,
            'jumlah_pekerja' => $jumlah_pekerja,
            'jumlah_pekerja_perempuan' => $jumlah_pekerja_perempuan,
            'jumlah_bina' => $jumlah_bina,
            'total_perusahaan' => $total_perusahaan,
            'gp2sp' => $gp2sp,

            'puskesmas_id' => $puskesmas_id,
            'user_id' => $user_id,
        ];

        if ($id_perusahaan == null) {
            $save = $this->Puskesmas->savePerusahaan($data_params);
        } else{
            $save = $this->Puskesmas->editPerusahaan($data_params);
        }

        return response()->json($save);
    }

    public function delete_Perusahaan(Request $request)
    {
        $id = $request->input('id_perusahaan');

        $where =[
            'id' => $id,
        ];

        $dataUpdate = [
            'deleted_at' => date('Y-m-d H:i:s'),
        ];

        $upd = bina_perusahaan::where($where)->update($dataUpdate);

        if ($upd != 0) {
            $is_save = true;
            $msg = "Data berhasil dihapus";
        } else {
            $is_save = false;
            $msg = "Data gagal dihapus";
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return response()->json($r);
    }

    public function get_Fisik_kesmas(Request $request)
    {
        $data = [];
        $id_puskesmas = Auth::user()->puskesmas_id;

        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');

        $where =[
            'puskesmas_id' => $id_puskesmas,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        $select = [
            'tahun',
            'bulan',
            'peregangan_type',
            'senam_type',
            'bugar_kurang_sekali',
            'bugar_kurang',
            'bugar_cukup',
            'bugar_baik',
            'bugar_sangat_baik',
            'bugar_total',
        ];

        $get_data = pkm_olahraga_internals::select($select)->where($where)->get();

        // dd($get_data->first());
        if ($get_data->isNotEmpty()) {
            $is_success = true;
            $msg = 'Data Tersedia';
            $data = $get_data->first();
        } else {
            $is_success = true;
            $msg = 'Data Tidak Tersedia';
            $data =[
            ];
        }

        $r = array('success' => $is_success, 'msg' => $msg,'data'=>$data);
        // dd($r);
        return response()->json($r);
    }

    public function save_Fisik_kesmas(Request $request)
    {
        $user_id = Auth::user()->id;
        $puskesmas_id = Auth::user()->puskesmas_id;

        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');
        $peregangan_type = $request->input('peregangan_type');
        $senam_type = $request->input('senam_type');
        $bugar_kurang_sekali = $request->input('bugar_kurang_sekali');
        $bugar_kurang = $request->input('bugar_kurang');
        $bugar_cukup = $request->input('bugar_cukup');
        $bugar_baik = $request->input('bugar_baik');
        $bugar_sangat_baik = $request->input('bugar_sangat_baik');
        $bugar_total = $request->input('bugar_jumlah_peserta');

        $data_params=[
            'user_id'=>$user_id,
            'puskesmas_id'=>$puskesmas_id,

            'bulan'=>$bulan,
            'tahun'=>$tahun,
            'peregangan_type'=>$peregangan_type,
            'senam_type'=>$senam_type,
            'bugar_kurang_sekali'=>$bugar_kurang_sekali,
            'bugar_kurang'=>$bugar_kurang,
            'bugar_cukup'=>$bugar_cukup,
            'bugar_baik'=>$bugar_baik,
            'bugar_sangat_baik'=>$bugar_sangat_baik,
            'bugar_total'=>$bugar_total,
        ];

        $save = $this->Puskesmas->saveFisikKesmas($data_params);
        return response()->json($save);

    }

    public function get_kebjas_Sekolah(Request $request)
    {
        $data = [];
        $id_puskesmas = Auth::user()->puskesmas_id;

        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');

        $where =[
            'puskesmas_id' => $id_puskesmas,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        $select = [
            'bulan',
            'tahun',
            'sekolah_jumlah',
            'sekolah_total_siswa',
            'sekolah_bugar_sangat_kurang',
            'sekolah_bugar_kurang',
            'sekolah_bugar_cukup',
            'sekolah_bugar_baik',
            'sekolah_bugar_sangat_baik',
            'sekolah_bugar_total',
            'smp_jumlah',
            'smp_total_siswa',
            'smp_bugar_sangat_kurang',
            'smp_bugar_kurang',
            'smp_bugar_cukup',
            'smp_bugar_baik',
            'smp_bugar_sangat_baik',
            'smp_bugar_total',
            'sma_jumlah',
            'sma_total_siswa',
            'sma_bugar_sangat_kurang',
            'sma_bugar_kurang',
            'sma_bugar_cukup',
            'sma_bugar_baik',
            'sma_bugar_sangat_baik',
            'sma_bugar_total',
        ];

        $get_data = pkm_olahraga_eksternals::select($select)->where($where)->get();

        // dd($get_data->first());
        if ($get_data->isNotEmpty()) {
            $is_success = true;
            $msg = 'Data Tersedia';
            $data = $get_data->first();
        } else {
            $is_success = true;
            $msg = 'Data Tidak Tersedia';
            $data =[
            ];
        }

        $r = array('success' => $is_success, 'msg' => $msg,'data'=>$data);
        // dd($r);
        return response()->json($r);
    }

    public function save_kebjas_sekolah(Request $request)
    {
        $data = $request->input();

        // dd($data);
        $save = $this->Puskesmas->saveKebjasSekolah($data);
        return response()->json($save);
    }

    public function get_kelompok_bugar(Request $request)
    {
        $data = [];
        $id_puskesmas = Auth::user()->puskesmas_id;

        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');

        $where =[
            'puskesmas_id' => $id_puskesmas,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        $select = [
            'bulan',
            'tahun',
            'kelompok_jumlah',
            'kelompok_total',
            'kelompok_bugar_sangat_kurang',
            'kelompok_bugar_kurang',
            'kelompok_bugar_cukup',
            'kelompok_bugar_baik',
            'kelompok_bugar_sangat_baik',
            'kelompok_bugar_total',
        ];

        $get_data = pkm_olahraga_eksternals::select($select)->where($where)->get();

        // dd($get_data->first());
        if ($get_data->isNotEmpty()) {
            $is_success = true;
            $msg = 'Data Tersedia';
            $data = $get_data->first();
        } else {
            $is_success = true;
            $msg = 'Data Tidak Tersedia';
            $data =[
            ];
        }

        $r = array('success' => $is_success, 'msg' => $msg,'data'=>$data);
        // dd($r);
        return response()->json($r);
    }

    public function save_kelompok_bugar(Request $request)
    {
        $data = $request->input();

        // dd($data);
        $save = $this->Puskesmas->saveKelompokBugar($data);
        return response()->json($save);
    }

    public function get_kebjas_Lansia(Request $request)
    {
        $data = [];
        $id_puskesmas = Auth::user()->puskesmas_id;

        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');

        $where =[
            'puskesmas_id' => $id_puskesmas,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        $select = [
            'bulan',
            'tahun',
            'senam_lansia_kelompok',
            'senam_lansia_total',
        ];

        $get_data = pkm_olahraga_eksternals::select($select)->where($where)->get();

        // dd($get_data->first());
        if ($get_data->isNotEmpty()) {
            $is_success = true;
            $msg = 'Data Tersedia';
            $data = $get_data->first();
        } else {
            $is_success = true;
            $msg = 'Data Tidak Tersedia';
            $data =[
            ];
        }

        $r = array('success' => $is_success, 'msg' => $msg,'data'=>$data);
        // dd($r);
        return response()->json($r);
    }

    public function save_kebjas_lansia(Request $request)
    {
        $data = $request->input();

        // dd($data);
        $save = $this->Puskesmas->saveKebjasLansia($data);
        return response()->json($save);
    }

    public function get_kebjas_Asn(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;
        $bulan = $request->get('bulan');
        $tahun = $request->get('tahun');

        $where = [
            'puskesmas_id' => $id_puskesmas,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'deleted_at' =>null,
        ];

        $kebjas_asn = pembinaan_asn::where($where)->get()->toArray();

        // dd($kebjas_asn);
        if ($request->ajax()) {

            return Datatables::of($kebjas_asn)->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '<a href="javascript:void(0)" class="btn btn-primary btn-sm" onclick="edit_Kebjas_pekerja('.$row['id'].');" >Edit</a>';
                    $btn = $btn.'<a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="del_Kebjas_pekerja('.$row['id'].',\''.$row['jenis_instansi'].'\')">Delete</a>';
                    // $btn = $btn.'<a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="">Delete</a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function get_kebjas_ASN_id(Request $request)
    {
        $id = $request->input('id');
        $where =[
            'id' => $id,
        ];

        $getData = pembinaan_asn::where($where)->first();
        if ($getData) {
            $is_success = true;
            $msg = 'Data Tersedia';
            $data = $getData;
        } else {
            $is_success = false;
            $msg = 'Data Tidak Tersedia';
            $data = [];
        }

        $r = array('success' => $is_success, 'msg' => $msg, 'data' => $data);

        // dd($r);
        return $r;
    }

    public function save_kebjas_ASN(Request $request)
    {
        $id_kebjas_asn = $request->input('id_kebjas_asn');

        $data_params = $request->input();

        if ($id_kebjas_asn == null) {
            $save = $this->Puskesmas->saveKebjasASN($data_params);
        } else{
            $save = $this->Puskesmas->editKebjasASN($data_params);
        }

        return response()->json($save);
    }

    public function del_kebjas_ASN(Request $request)
    {
        $id = $request->input('id_kebjas_asn');

        $where =[
            'id' => $id,
        ];

        $dataUpdate = [
            'deleted_at' => date('Y-m-d H:i:s'),
        ];

        $upd = pembinaan_asn::where($where)->update($dataUpdate);

        if ($upd != 0) {
            $is_save = true;
            $msg = "Data berhasil dihapus";
        } else {
            $is_save = false;
            $msg = "Data gagal dihapus";
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return response()->json($r);

    }

    public function get_kebjas_Haji(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;
        $bulan = $request->get('bulan');
        $tahun = $request->get('tahun');

        $where = [
            'puskesmas_id' => $id_puskesmas,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'deleted_at' =>null,
        ];

        $kebjas_haji = pembinaan_haji::where($where)->get()->toArray();

        // dd($kebjas_haji);
        if ($request->ajax()) {

            return Datatables::of($kebjas_haji)->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '<a href="javascript:void(0)" class="btn btn-primary btn-sm" onclick="edit_Kebjas_haji('.$row['id'].');" >Edit</a>';
                    $btn = $btn.'<a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="del_Kebjas_haji('.$row['id'].',\''.$row['lokasi_kegiatan'].'\')">Delete</a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function get_kebjas_Haji_id(Request $request)
    {
        $id = $request->input('id');
        $where =[
            'id' => $id,
        ];

        $getData = pembinaan_haji::where($where)->first();
        if ($getData) {
            $is_success = true;
            $msg = 'Data Tersedia';
            $data = $getData;
        } else {
            $is_success = false;
            $msg = 'Data Tidak Tersedia';
            $data = [];
        }

        $r = array('success' => $is_success, 'msg' => $msg, 'data' => $data);

        // dd($r);
        return $r;
    }

    public function save_kebjas_Haji(Request $request)
    {
        $id_kebjas_haji = $request->input('id_kebjas_haji');

        $data_params = $request->input();

        if ($id_kebjas_haji == null) {
            $save = $this->Puskesmas->saveKebjasHaji($data_params);
        } else{
            $save = $this->Puskesmas->editKebjasHaji($data_params);
        }

        return response()->json($save);
    }

    public function del_kebjas_Haji(Request $request)
    {
        $id = $request->input('id_kebjas_haji');

        $where =[
            'id' => $id,
        ];

        $dataUpdate = [
            'deleted_at' => date('Y-m-d H:i:s'),
        ];

        $upd = pembinaan_haji::where($where)->update($dataUpdate);

        if ($upd != 0) {
            $is_save = true;
            $msg = "Data berhasil dihapus";
        } else {
            $is_save = false;
            $msg = "Data gagal dihapus";
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return response()->json($r);

    }

    public function get_kelga_Bumil(Request $request)
    {
        $data = [];
        $id_puskesmas = Auth::user()->puskesmas_id;

        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');

        $where =[
            'puskesmas_id' => $id_puskesmas,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        $select = [
            'bulan',
            'tahun',
            'senam_hamil_kelompok',
            'senam_hamil_total',
        ];

        $get_data = pkm_olahraga_eksternals::select($select)->where($where)->get();

        // dd($get_data->first());
        if ($get_data->isNotEmpty()) {
            $is_success = true;
            $msg = 'Data Tersedia';
            $data = $get_data->first();
        } else {
            $is_success = true;
            $msg = 'Data Tidak Tersedia';
            $data =[
            ];
        }

        $r = array('success' => $is_success, 'msg' => $msg,'data'=>$data);
        // dd($r);
        return response()->json($r);
    }

    public function save_kelga_bumil(Request $request)
    {
        $data = $request->input();

        // dd($data);
        $save = $this->Puskesmas->saveKelgaBumil($data);
        return response()->json($save);
    }

    public function get_kelga_Masyarakat(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;
        $bulan = $request->get('bulan');
        $tahun = $request->get('tahun');

        $where = [
            'puskesmas_id' => $id_puskesmas,
            'bulan' => $bulan,
            'tahun' => $tahun,
            // 'bulan' => '11',
            // 'tahun' => '2020',
            'deleted_at' =>null,
        ];

        $kelga_mas = pembinaan_masyarakat::where($where)->get()->toArray();

        // dd($kelga_mas);
        if ($request->ajax()) {

            return Datatables::of($kelga_mas)->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = '<a href="javascript:void(0)" class="btn btn-primary btn-sm" onclick="edit_Kelga_masyarakat('.$row['id'].');" >Edit</a>';
                    $btn = $btn.'<a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="del_Kelga_masyarakat('.$row['id'].')">Delete</a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function get_kelga_Masyarakat_id(Request $request)
    {
        $id = $request->input('id');
        $where =[
            'id' => $id,
        ];

        $getData = pembinaan_masyarakat::where($where)->first();
        if ($getData) {
            $is_success = true;
            $msg = 'Data Tersedia';
            $data = $getData;
        } else {
            $is_success = false;
            $msg = 'Data Tidak Tersedia';
            $data = [];
        }

        $r = array('success' => $is_success, 'msg' => $msg, 'data' => $data);

        // dd($r);
        return $r;
    }

    public function save_kelga_Masyarakat(Request $request)
    {
        $id_kelga_kelmas = $request->input('id_kelga_kelmas');

        $data_params = $request->input();

        if ($id_kelga_kelmas == null) {
            $save = $this->Puskesmas->saveKelgaMas($data_params);
        } else{
            $save = $this->Puskesmas->editKelgaMas($data_params);
        }

        return response()->json($save);
    }

    public function del_kelga_Masyarakat(Request $request)
    {
        $id = $request->input('id');

        $where =[
            'id' => $id,
        ];

        $dataUpdate = [
            'deleted_at' => date('Y-m-d H:i:s'),
        ];

        $upd = pembinaan_masyarakat::where($where)->update($dataUpdate);

        if ($upd != 0) {
            $is_save = true;
            $msg = "Data berhasil dihapus";
        } else {
            $is_save = false;
            $msg = "Data gagal dihapus";
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return response()->json($r);

    }

    public function get_Pel_Kesorga(Request $request)
    {
        $data = [];
        $id_puskesmas = Auth::user()->puskesmas_id;

        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');

        $where =[
            'puskesmas_id' => $id_puskesmas,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        $select = [
            'bulan',
            'tahun',
            'cidera_olahraga',
            'edukasi_bbtt',
        ];

        $get_data = pelayanan_kesorga::select($select)->where($where)->get();

        // dd($get_data->first());
        if ($get_data->isNotEmpty()) {
            $is_success = true;
            $msg = 'Data Tersedia';
            $data = $get_data->first();
        } else {
            $is_success = true;
            $msg = 'Data Tidak Tersedia';
            $data =[
            ];
        }

        $r = array('success' => $is_success, 'msg' => $msg,'data'=>$data);
        // dd($r);
        return response()->json($r);
    }

    public function save_Pel_Kesorga(Request $request)
    {
        $data = $request->input();

        // dd($data);
        $save = $this->Puskesmas->savePelKesorga($data);
        return response()->json($save);
    }

    public function get_Data_Dukung(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;
        $tahun = $request->input('tahun');

        $data_params = [
            'puskesmas_id' => $id_puskesmas,
            'tahun' => $tahun,
            'deleted_at' =>null,
        ];

        $get_data = $this->Puskesmas->getData_Dukung($data_params);

        // dd($kelga_mas);
        if ($request->ajax()) {

            return Datatables::of($get_data)->addIndexColumn()
                ->addColumn('file', function($row){
                    if ($row['file_upload']==null) {
                        // <input name="file_dukung" id="file_dukung'.$row['bulanInt'].'" type="file" class="form-control" placeholder="Upload Berkas" accept="application/pdf"/>
                        $btn = '<div class="input-group mb-5">
                        <input name="file_dukung" id="file_dukung'.$row['bulanInt'].'" type="file" class="form-control" placeholder="Upload Berkas" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"/>
                        <button type="button" class="btn btn-primary m-btn" onclick="UploadFile('.$row['bulanInt'].')"><i class="la la-upload"></i> Upload</button>
                        </div>';
                    } else {
                        // $btn = '<div class=""><label class="form-control-label"><strong>'.$row['file_upload'].'</strong></label></div>';
                        $btn = '<span class="badge badge-success badge-lg">'.$row['file_upload'].'</span>';

                        $file = $row['file_upload'];
                        // $btn = '<div class="input-group mb-5">
                        // <input type="file" class="form-control" placeholder="Upload Berkas" accept="application/pdf"/>
                        // <button type="sumbit" class="btn btn-primary m-btn"><i class="la la-upload"></i> Upload</button>
                        // </div>';
                    }
                    return $btn;
                })
                ->addColumn('status', function($row){
                    if ($row['status']=='0') {
                        $btn = '<div class="" style="color: #f4516c;"><label class="form-control-label"><strong><i class="la la-exclamation" style="color: #f4516c;"></i> Belum diupload</strong></label></div>';
                    } else {
                        $btn = '<a href="javascript:void(0)" class="btn btn-icon btn-primary" onclick="viewDataDukung('.$row['bulanInt'].',\''.$row['file_upload'].'\')"><i class="fa fa-search" aria-hidden="true"></i></a>';
                        $btn = $btn.'<a href="javascript:void(0)" class="btn btn-icon btn-danger" onclick="delDataDukung('.$row['bulanInt'].',\''.$row['file_upload'].'\')"><i class="fa fa-trash" aria-hidden="true"></i></a>';
                        // $btn = $btn.'<a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="del_perusahaan('.$row->id.',\''.$row->nama.'\')">Delete</a>';
                    }
                    return $btn;
                })
                ->rawColumns(['status','file'])
                ->make(true);
        }
    }

    public function save_Data_Dukung(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');
        $file = $request->file('file');

        // $tgl = date('Ymd_His');
        $bulan_format = sprintf("%02d", $bulan);

        // Mendapatkan Nama File
        // $nama_file = $file->getClientOriginalName();
        $nama_file = $id_puskesmas.'_'.$bulan_format.$tahun;

        // Mendapatkan Extension File
        $extension = $file->getClientOriginalExtension();

        // Mendapatkan Ukuran File
        $ukuran_file = $file->getSize();

        // Proses Upload File
        $destinationPath = public_path('data_dukung');
        $file_name = $nama_file.'.'.$extension;
        $upload = $file->move($destinationPath,$file_name);

        if($upload) {
            $data_params = [
                'puskesmas_id' => $id_puskesmas,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'file_upload' => $file_name,
            ];
            $save_data = $this->Puskesmas->saveData_Dukung($data_params);
        } else {
            $save_data = array('success' => 'false', 'msg' => 'Gagal unggah berkas');
        }
        return response()->json($save_data);
    }

    public function del_Data_Dukung(Request $request)
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');
        $fileupload = $request->input('fileupload');

        $where = [
            'puskesmas_id'=>$id_puskesmas,
            'bulan'=>$bulan,
            'tahun'=>$tahun,
        ];

        File::delete('data_dukung/'.$fileupload);

        $del = data_dukung::where($where)->delete();

        if ($del != 0) {
            $is_save = true;
            $msg = "Data berhasil dihapus";
        } else {
            $is_save = false;
            $msg = "Data gagal dihapus";
        }

        $r = array('success' => $is_save, 'msg' => $msg);

        return response()->json($r);
    }

    public function view_Data_Dukung(Request $request)
    {
        # code...
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
