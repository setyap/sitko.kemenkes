<?php

namespace App\Http\Controllers\Backend;

use App\Exports\scope\kotkab\FisikPkmExport;
use App\Exports\scope\kotkab\KelgaExport;
use App\Exports\scope\kotkab\PelayananPakExport;
use App\Exports\scope\kotkab\PelKesgaExport;
use App\Exports\scope\kotkab\PembinaanKerjasExport;
use App\Exports\scope\kotkab\PembinaanUkkExport;
use App\Exports\scope\kotkab\SkriningPekerjaExport;
use App\Exports\scope\kotkab\KebjasExport;
use App\Http\Controllers\Controller;
use App\Models\Scope\Provinsi;
use App\Models\Table\pkm_olahraga_internals;
use App\Models\User;
use Illuminate\Http\Request;

use Auth;
use App\Models\Scope\Puskesmas;
use App\Models\Scope\Kotkab;
use App\Models\UserData;
use App\Models\Scope\DashboardModels;
use App\Models\Table\skrining_kesehatan_pekerja;
use App\Exports\scope\kotkab\SkriningPasienExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Hash;

use File;
use PDF;
use DataTables;

class KabupatenController extends Controller
{
    protected $id_puskesmas;
    protected $userDataClass;

    public function __construct()
    {
        $this->userDataClass = new UserData();
        $this->DashboardModels = new DashboardModels();
        $this->Kotkab = new Kotkab();
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $id_kabupaten = Auth::user()->kabupaten_id;
        // dd(Auth::user());

        $data_profile = $this->userDataClass->getData_kotkab($id_kabupaten);

        $tahun = $request->get('tahun');


        $dash_params = array(
            'tahun' =>  $tahun,
            'id_kabupaten' => $id_kabupaten,
        );

        $data_dashboard = $this->Kotkab->getDashboard($dash_params);
        $data_ukk = $this->Kotkab->getDashUKK($dash_params);
        $kelompok_olahraga = $this->Kotkab->getDashKelompokOlahraga($dash_params);
        $pemb_haji = $this->Kotkab->getDashHaji($dash_params);
        $bina_kerja = $this->Kotkab->getDashPerusahaan($dash_params);

        $data_arr = [
            'profile' => $data_profile,
            'dashboard'=> $data_dashboard,
            'pos_ukk'=> $data_ukk,
            'kelompok_olahraga'=> $kelompok_olahraga,
            'pemb_haji'=> $pemb_haji,
            'bina_kerja'=> $bina_kerja,
        ];
        // dd($data_arr);

        return view('backend.scope.kotkab.dashboard',$data_arr);
        // return view('backend.parts.under_construction');
    }

    public function entry_data(Request $request)
    {
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');
        $data = $request->input();
        // dd($data);
        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
        );

        $data_skrining = $this->Kotkab->get_DataSkrining($dash_params);

        $data_arr = [
            'data_skrining' => $data_skrining,
        ];

        // dd($data_skrining);
        return view('backend.scope.kotkab.entry_data',$data_arr);
    }

    public function getSkrining_Id(Request $request)
    {
        $id_skrining = $request->input('id_skrining');

        $where=[
            'id'=>$id_skrining,
        ];

        $getData = skrining_kesehatan_pekerja::where($where)->first();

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
        return response()->json($r);
    }

    public function saveSkriningKesehatan(Request $request)
    {
        $id_skrining = $request->input('id_skrining');

        $data = $request->input();
        // dd($data);

        if ($id_skrining==null) {
            $save = $this->Kotkab->save_DataSkrining($data);
        } else {
            $save = $this->Kotkab->edit_DataSkrining($data);
        }

        return response()->json($save);
    }

    public function delSkrining_Id(Request $request)
    {
        $user_id = Auth::user()->id;
        $id = $request->input('id_skrining');

        $where =[
            'id' => $id,
        ];

        $dataUpdate = [
            'deleted_by' => $user_id,
            'deleted_at' => date('Y-m-d H:i:s'),
        ];

        $upd = skrining_kesehatan_pekerja::where($where)->update($dataUpdate);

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

    public function skrining_kesehatan_pasien(Request $request)
    {
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');
        $data = $request->input();
        // dd($data);
        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
        );

        $data_skrining = $this->Kotkab->get_DataSkriningPasien($dash_params);

        $data_arr = [
            'data_skrining' => $data_skrining,
        ];

        // dd($data_skrining);
        return view('backend.scope.kotkab.skrining_kesehatan',$data_arr);
    }



    public function rekapSkriningPasien_pdf(Request $request)
    {
        $kabupaten_id = Auth::user()->kabupaten_id;
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            // 'puskesmas_id' => $kabupaten_id,
        );

        $data_user = $this->userDataClass->getData_kotkab($kabupaten_id);
        $data_skrining = $this->Kotkab->get_DataSkriningPasien($dash_params);
        $nama = $data_user->nama_fasyankes;
        // $data_pkm = $this->userDataClass->getData_pkm($this->id_puskesmas);


        $data_arr = [
            'user' => $data_user,
            'data_skrining' => $data_skrining,
            'tahun' => $tahun,
            'bulan' => $bulan,
        ];
        // dd($data_arr);

        $pdf = PDF::loadview('backend.scope.kotkab.skrining_kesehatan_pasien_pdf', $data_arr);

    	// return $pdf->download('laporan.pdf');
    	return $pdf->stream('Skrining Kesehatan Pasien_'.$nama.'_'.$bulan.'-'.$tahun.'.pdf');
    }

    public function rekapSkriningPasien_excel(Request $request)
    {
        $kabupaten_id = Auth::user()->kabupaten_id;

        $data_user = $this->userDataClass->getData_kotkab($kabupaten_id);
        $nama = $data_user->nama;
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

    	return Excel::download(new SkriningPasienExport($bulan,$tahun), 'Skrining Kesehatan Pasien_'.$nama.'_'.$bulan.'-'.$tahun.'.xlsx');
    }

    public function rekapSkriningPekerja_pdf(Request $request)
    {
        $kabupaten_id = Auth::user()->kabupaten_id;
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            'puskesmas_id' => $kabupaten_id,
        );

        $data_user = $this->userDataClass->getData_kotkab($kabupaten_id);
        $data_skrining = $this->Kotkab->get_DataSkrining($dash_params);
        $nama = $data_user->nama;
        // $data_pkm = $this->userDataClass->getData_pkm($this->id_puskesmas);


        $data_arr = [
            'user' => $data_user,
            'data_skrining' => $data_skrining,
            'tahun' => $tahun,
            'bulan' => $bulan,
        ];
        // dd($data_arr);

        $pdf = PDF::loadview('backend.scope.kotkab.skrining_kesehatan_pekerja_pdf', $data_arr);

    	// return $pdf->download('laporan.pdf');
    	return $pdf->stream('Skrining Kesehatan Pasien_'.$nama.'_'.$bulan.'-'.$tahun.'.pdf');
    }

    public function rekapSkriningPekerja_excel(Request $request)
    {
        $kabupaten_id = Auth::user()->kabupaten_id;

        $data_user = $this->userDataClass->getData_kotkab($kabupaten_id);
        $nama = $data_user->nama_fasyankes;
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

    	return Excel::download(new SkriningPekerjaExport($bulan,$tahun), 'Skrining Kesehatan Pekerja_'.$nama.'_'.$bulan.'-'.$tahun.'.xlsx');
    }

    public function data_puskesmas()
    {
        return view('backend.scope.kotkab.management_data.data_puskesmas');
    }

    public function data_user()
    {

        $data_provinsi = Provinsi::get()->toArray();
        // $data_kotkab = Kotkab::get()->toArray();
        $data_arr = [
            'data_provinsi' => $data_provinsi,
            // 'data_kotkab' => $data_kotkab,
        ];
        return view('backend.scope.kotkab.management_data.data_user', $data_arr);
    }

    public function get_Data_Puskesmas(Request $request)
    {
        $pkm = $this->Kotkab->get_DataPuskesmas();

        if ($request->ajax()) {

            return Datatables::of($pkm)
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" class="btn btn-primary btn-sm" onclick="edit_data(' . $row['id'] . ');" >Edit</a>';
                    $btn = $btn . '<a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="del_data(' . $row['id'] . ')">Delete</a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function get_Puskesmas_id(Request $request)
    {
        $id = $request->get('id');

        $getData = Puskesmas::where('id', $id)->first();
        // dd($getData);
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

    public function save_puskesmas(Request $request)
    {
        $id = $request->input('input_id');
        $nama = $request->input('input_nama');
        $kode = $request->input('input_kode');
        $alamat = $request->input('input_alamat');
        $id_prov = Auth::user()->provinsi_id;
        $id_kab = Auth::user()->kabupaten_id;

        $kode_prov = Provinsi::where('id', $id_prov)->first()->toArray()['kode_provinsi'];
        $kode_kab = Kotkab::where('id', $id_kab)->first()->toArray()['kode_kabupaten'];

        // dd($data_params);
        $data_params = [
            'nama_fasyankes' => $nama,
            'kode_fasyankes' => $kode,
            'alamat_fasyankes' => $alamat,
            'id_provinsi' => $id_prov,
            'kd_provinsi' => $kode_prov,
            'id_kabupaten' => $id_kab,
            'kode_kabupaten' => $kode_kab,
        ];

        if ($id == null) {
            $processSave = Puskesmas::insert($data_params);

        } else {
            $where = [
                'id' => $id,
            ];

            $processSave = Puskesmas::where($where)->update($data_params);
        }

        if ($processSave != 0) {
            $is_save = true;
            $msg = "Data berhasil disimpan";
        } else {
            $is_save = false;
            $msg = "Data gagal disimpan";
        }

        $r = array('success' => $is_save, 'msg' => $msg);


        return response()->json($r);

    }

    public function del_puskesmas(Request $request)
    {
        $id = $request->input('id');
        $where = [
            'id' => $id,
        ];

        $del = Puskesmas::where($where)->delete();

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

    public function get_Data_Users(Request $request)
    {
        $user = $this->Kotkab->get_DataUser();

        if ($request->ajax()) {

            return Datatables::of($user)
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" class="btn btn-primary btn-sm" onclick="edit_data(' . $row['id'] . ');" >Edit</a>';
                    $btn = $btn . '<a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="del_data(' . $row['id'] . ')">Delete</a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function get_User_id(Request $request)
    {
        $id = $request->get('id');

        $getData = User::where('id', $id)->first();
        // dd($getData);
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

    public function save_user(Request $request)
    {
        $id = $request->input('input_id');
        $first_name = $request->input('input_nama_depan');
        $last_name = $request->input('input_nama_belakang');
        $email = $request->input('input_email');
        $phone = $request->input('input_telepon');
        $password = $request->input('input_password');
        $scope = $request->input('input_tingkat');
        $provinsi_id = Auth::user()->provinsi_id;
        $kabupaten_id = Auth::user()->kabupaten_id;
        $puskesmas_id = $request->input('input_puskesmas');

        // Hash::make($new_password);

        if ($scope == 'puskesmas') {
            $wilayah = $puskesmas_id;
        } else if ($scope == 'kotkab') {
            $wilayah = $kabupaten_id;
        } else if ($scope == 'provinsi') {
            $wilayah = $provinsi_id;
        } else {
            $wilayah = null;
        }

        $data_params = [
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'password' => Hash::make($password),
            'phone' => $phone,
            'scope' => $scope,
            'wilayah_id' => $wilayah,
            'provinsi_id' => $provinsi_id,
            'kabupaten_id' => $kabupaten_id,
            'puskesmas_id' => $puskesmas_id,
        ];

        // dd($data_params);

        $cek_data = User::where(['email' => $email])->get()->toArray();

        if ($cek_data!=[]) {
            $r = array('success' => false, 'msg' => 'Email sudah terdaftar. Silahkan atur ulang sandi atau hubungi administrator');
            return response()->json($r);
        }


        if ($id == null) {

            $processSave = User::insert($data_params);

        } else {
            $where = [
                'id' => $id,
            ];

            $processSave = User::where($where)->update($data_params);
        }

        if ($processSave != 0) {
            $is_save = true;
            $msg = "Data berhasil disimpan";
        } else {
            $is_save = false;
            $msg = "Data gagal disimpan";
        }

        $r = array('success' => $is_save, 'msg' => $msg);


        return response()->json($r);
    }

    public function del_user(Request $request)
    {
        $id = $request->input('id');
        $where = [
            'id' => $id,
        ];

        $del = User::where($where)->delete();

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

    // Laporan Begin
    public function laporan() {
        return view('backend.scope.kotkab.laporan');
    }

    public function rekapPAK() {
        return view('backend.scope.kotkab.rekapitulasi_data.pelayanan_pak');
    }

    public function getRekapPAK(Request $request)
    {
        $kabupaten_id = Auth::user()->kabupaten_id;

        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            'kabupaten_id' => $kabupaten_id,
        );

        $data = $this->Kotkab->getData_RekapPAK($dash_params);
        return response()->json($data);
    }

    public function rekapPAK_excel(Request $request)
    {
        $kabupaten_id = Auth::user()->kabupaten_id;

        $data_user = $this->userDataClass->getData_kotkab($kabupaten_id);
        $nama = $data_user->nama;
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

    	return Excel::download(new PelayananPakExport($bulan,$tahun), 'PAK_'.$nama.'_'.$bulan.'-'.$tahun.'.xlsx');
    }

    public function rekapUKK() {
        return view('backend.scope.kotkab.rekapitulasi_data.pembinaan_ukk');
    }

    public function getRekapUKK(Request $request)
    {
        $kabupaten_id = Auth::user()->kabupaten_id;

        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            'kabupaten_id' => $kabupaten_id,
        );

        $data = $this->Kotkab->getData_RekapUKK($dash_params);
        return response()->json($data);
    }

    public function rekapUKK_excel(Request $request)
    {
        $kabupaten_id = Auth::user()->kabupaten_id;

        $data_user = $this->userDataClass->getData_kotkab($kabupaten_id);
        $nama = $data_user->nama;
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

    	return Excel::download(new PembinaanUkkExport($bulan,$tahun), 'UKK_'.$nama.'-'.$tahun.'.xlsx');
    }

    public function rekapKerjas()
    {
        return view('backend.scope.kotkab.rekapitulasi_data.pembinaan_kerjas');
    }

    public function getRekapKerjas(Request $request)
    {
        $kabupaten_id = Auth::user()->kabupaten_id;

        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            'kabupaten_id' => $kabupaten_id,
        );

        $data = $this->Kotkab->getData_RekapKerjas($dash_params);
        return response()->json($data);
    }

    public function rekapKerjas_excel(Request $request)
    {
        $kabupaten_id = Auth::user()->kabupaten_id;

        $data_user = $this->userDataClass->getData_kotkab($kabupaten_id);
        $nama = $data_user->nama;
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

    	return Excel::download(new PembinaanKerjasExport($bulan,$tahun), 'Perusahaan_'.$nama.'-'.$tahun.'.xlsx');
    }

    public function rekapFisikPKM()
    {
        return view('backend.scope.kotkab.rekapitulasi_data.fisik_pkm');
    }

    public function getRekapFisik(Request $request)
    {
        $kabupaten_id = Auth::user()->kabupaten_id;

        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            'kabupaten_id' => $kabupaten_id,
        );

        $data = $this->Kotkab->getData_RekapFisik($dash_params);
        return response()->json($data);
    }

    public function RekapFisikPKM_excel(Request $request)
    {
        $kabupaten_id = Auth::user()->kabupaten_id;

        $data_user = $this->userDataClass->getData_kotkab($kabupaten_id);
        $nama = $data_user->nama;
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

    	return Excel::download(new FisikPkmExport($bulan,$tahun), 'Aktivitas Fisik_'.$nama.'-'.$tahun.'.xlsx');
    }

    public function rekapKebjas()
    {
        return view('backend.scope.kotkab.rekapitulasi_data.kebjas');
    }

    public function getRekapKebjas(Request $request)
    {
        $kabupaten_id = Auth::user()->kabupaten_id;

        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            'kabupaten_id' => $kabupaten_id,
        );

        $data = $this->Kotkab->getData_RekapKebjas($dash_params);
        return response()->json($data);
    }

    public function RekapKebjas_excel(Request $request)
    {
        $kabupaten_id = Auth::user()->kabupaten_id;

        $data_user = $this->userDataClass->getData_kotkab($kabupaten_id);
        $nama = $data_user->nama;
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

        return Excel::download(new KebjasExport($bulan,$tahun), 'Kebugaran Jasmani_'.$nama.'_'.$bulan.'-'.$tahun.'.xlsx');
    }

    public function RekapKelga()
    {
        return view('backend.scope.kotkab.rekapitulasi_data.kelga');
    }

    public function getRekapKelga(Request $request)
    {
        $kabupaten_id = Auth::user()->kabupaten_id;

        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            'kabupaten_id' => $kabupaten_id,
        );

        $data = $this->Kotkab->getData_RekapKelga($dash_params);
        return response()->json($data);
    }

    public function RekapKelga_excel(Request $request)
    {
        $kabupaten_id = Auth::user()->kabupaten_id;

        $data_user = $this->userDataClass->getData_kotkab($kabupaten_id);
        $nama = $data_user->nama;
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

        return Excel::download(new KelgaExport($bulan,$tahun), 'Kelompok Olahraga_'.$nama.'_'.$bulan.'-'.$tahun.'.xlsx');
    }

    public function rekapPelKesga()
    {
        return view('backend.scope.kotkab.rekapitulasi_data.pelkesga');
    }

    public function getrekapPelKesga(Request $request)
    {
        $kabupaten_id = Auth::user()->kabupaten_id;

        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            'kabupaten_id' => $kabupaten_id,
        );

        $data = $this->Kotkab->getData_RekapPelKesga($dash_params);
        return response()->json($data);
    }

    public function RekapPelKesga_excel(Request $request)
    {
        $kabupaten_id = Auth::user()->kabupaten_id;

        $data_user = $this->userDataClass->getData_kotkab($kabupaten_id);
        $nama = $data_user->nama;
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

        return Excel::download(new PelKesgaExport($bulan,$tahun), 'Kesehatan Olahraga_'.$nama.'_'.$bulan.'-'.$tahun.'.xlsx');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
