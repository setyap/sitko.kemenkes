<?php

namespace App\Http\Controllers\Backend;

use App\Exports\scope\pusat\FisikPkmExport;
use App\Exports\scope\pusat\KebjasExport;
use App\Exports\scope\pusat\KelgaExport;
use App\Exports\scope\pusat\PelayananPakExport;
use App\Exports\scope\pusat\PelKesgaExport;
use App\Exports\scope\pusat\PembinaanKerjasExport;
use App\Exports\scope\pusat\PembinaanUkkExport;
use App\Exports\scope\pusat\SkriningPekerjaExport;
use App\Http\Controllers\Controller;
use App\Models\Scope\Kotkab;
use App\Models\Scope\Nasional;
use App\Models\Scope\Provinsi;
use App\Models\Scope\Puskesmas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

use DB;
use DataTables;
use PDF;
use Auth;

class PusatController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()
    {
        $this->Nasional = new Nasional();
        $this->Kotkab = new Kotkab();
        $this->Puskesmas = new Puskesmas();

    }

    public function index(Request $request)
    {
        $tahun = $request->get('tahun');

        $dash_params = array(
            'tahun' =>  $tahun,
            // 'id_provinsi' => $id_provinsi,
        );

        $data_dashboard = $this->Nasional->getDashboard($dash_params);

        $data_arr = [
            'dashboard'=> $data_dashboard,
        ];

        // dd($data_arr);
        return view('backend.scope.pusat.dashboard',$data_arr);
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

        $data_skrining = $this->Nasional->get_DataSkrining($dash_params);

        $data_arr = [
            'data_skrining' => $data_skrining,
        ];

        return view('backend.scope.pusat.entry_data', $data_arr);
    }

    public function rekapSkriningPekerja_pdf(Request $request)
    {
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
        );

        $data_skrining = $this->Nasional->get_DataSkrining($dash_params);

        $nama = 'Nasional';

        $data_arr = [
            'data_skrining' => $data_skrining,
            'tahun' => $tahun,
            'bulan' => $bulan,
            'nama' => $nama,
        ];
        // dd($data_arr);

        $pdf = PDF::loadview('backend.scope.pusat.skrining_kesehatan_pekerja_pdf', $data_arr);

    	// return $pdf->download('laporan.pdf');
    	return $pdf->stream('Skrining Kesehatan Pasien_'.$nama.'_'.$bulan.'-'.$tahun.'.pdf');
    }

    public function rekapSkriningPekerja_excel(Request $request)
    {
        $nama = 'Nasional';
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

    	return Excel::download(new SkriningPekerjaExport($bulan,$tahun), 'Skrining Kesehatan Pekerja_'.$nama.'_'.$bulan.'-'.$tahun.'.xlsx');
    }

    public function data_user()
    {

        $data_provinsi = Provinsi::get()->toArray();
        // $data_kotkab = Kotkab::get()->toArray();
        $data_arr = [
            'data_provinsi' => $data_provinsi,
            // 'data_kotkab' => $data_kotkab,
        ];
        return view('backend.scope.pusat.management_data.data_user', $data_arr);
    }

    public function data_provinsi()
    {
        return view('backend.scope.pusat.management_data.data_provinsi');
    }

    public function data_puskesmas()
    {
        $data_provinsi = Provinsi::get()->toArray();
        $data_arr = [
            'data_provinsi' => $data_provinsi,
        ];
        return view('backend.scope.pusat.management_data.data_puskesmas', $data_arr);
    }

    public function data_kabupaten()
    {
        $data_provinsi = Provinsi::get()->toArray();

        $data_arr = [
            'data_provinsi' => $data_provinsi,
        ];
        // dd($data_arr);
        return view('backend.scope.pusat.management_data.data_kabupaten', $data_arr);
    }

    public function get_Data_Users(Request $request)
    {
        $user = $this->Nasional->get_DataUser();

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
        $provinsi_id = $request->input('input_provinsi');
        $kabupaten_id = $request->input('input_kotkab');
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
        if ($id == null) {
            if ($cek_data!=[]) {
                $r = array('success' => false, 'msg' => 'Email sudah terdaftar. Silahkan atur ulang sandi atau hubungi administrator');
                return response()->json($r);
            }
            $data_params['created_at']=date("Y-m-d H:i:s");
            $processSave = User::insert($data_params);

        } else {
            $where = [
                'id' => $id,
            ];
            $data_params['updated_at']=date("Y-m-d H:i:s");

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

    public function get_Data_Provinsi(Request $request)
    {
        $data_provinsi = Provinsi::get()->toArray();
        // dd($data_provinsi);
        if ($request->ajax()) {

            return Datatables::of($data_provinsi)->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" class="btn btn-primary btn-sm" onclick="edit_data(' . $row['id'] . ');" >Edit</a>';
                    $btn = $btn . '<a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="del_data(' . $row['id'] . ')">Delete</a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function get_Provinsi_id(Request $request)
    {
        $id = $request->get('id');

        $getData = Provinsi::where('id', $id)->first();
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

    public function save_provinsi(Request $request)
    {
        $id = $request->input('input_id');
        $nama = strtoupper($request->input('input_nama'));
        $kode = $request->input('input_kode');
        $latitude = $request->input('input_latitude');
        $longitude = $request->input('input_longitude');


        // dd($data_params);

        $data_params = [
            'nama' => $nama,
            'kode_provinsi' => $kode,
            'latitude' => $latitude,
            'longitude' => $longitude,
        ];

        if ($id == null) {
            $processSave = Provinsi::insert($data_params);
        } else {
            $where = [
                'id' => $id,
            ];

            $processSave = Provinsi::where($where)->update($data_params);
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

    public function del_provinsi(Request $request)
    {
        $id = $request->input('id');
        $where = [
            'id' => $id,
        ];

        $del = Provinsi::where($where)->delete();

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

    public function get_Data_Kabupaten(Request $request)
    {
        $data = Kotkab::select(DB::raw('wil_kabupaten.id,wil_kabupaten.nama,wil_kabupaten.kode_kabupaten,wil_provinsi.nama as provinsi'))
            ->leftjoin('wil_provinsi', 'wil_kabupaten.kode_provinsi', '=', 'wil_provinsi.kode_provinsi')
            ->get()->toArray();
        // dd($data);
        if ($request->ajax()) {

            return Datatables::of($data)->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" class="btn btn-primary btn-sm" onclick="edit_data(' . $row['id'] . ');" >Edit</a>';
                    $btn = $btn . '<a href="javascript:void(0)" class="btn btn-danger btn-sm" onclick="del_data(' . $row['id'] . ')">Delete</a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function get_Kabupaten_id(Request $request)
    {
        $id = $request->get('id');

        $getData = Kotkab::where('id', $id)->first();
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

    public function save_kabupaten(Request $request)
    {
        $id = $request->input('input_id');
        $nama = strtoupper($request->input('input_nama'));
        $kode = $request->input('input_kode');
        $id_prov = $request->input('input_provinsi');

        $data_params = [
            'id' => $id,
            'nama' => $nama,
            'kode' => $kode,
            'id_prov' => $id_prov,
        ];
        // dd($data_params);

        if ($id == null) {
            $processSave = $this->Kotkab->saveKotkab($data_params);
        } else {
            $processSave = $this->Kotkab->editKotkab($data_params);
        }

        return response()->json($processSave);

    }

    public function del_kabupaten(Request $request)
    {
        $id = $request->input('id');
        $where = [
            'id' => $id,
        ];

        $del = Kotkab::where($where)->delete();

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

    public function get_Data_Puskesmas(Request $request)
    {
        $pkm = $this->Nasional->get_DataPuskesmas();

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
        $id_prov = $request->input('input_provinsi');
        $id_kab = $request->input('input_kotkab');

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
            $cek = Puskesmas::where('kode_fasyankes',$kode)->first();
            if ($cek) {
                $r = array('success' => false, 'msg' => 'Kode Fasyankes Sudah Ada, Silahkan Cek Kembali');
                return response()->json($r);
            } else {
                $processSave = Puskesmas::insert($data_params);
                // $processSave = 1;
            }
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

    // Laporan Begin
    public function laporan() {
        return view('backend.scope.pusat.laporan');
    }

    public function rekapPAK() {
        return view('backend.scope.pusat.rekapitulasi_data.pelayanan_pak');
    }

    public function getRekapPAK(Request $request)
    {
        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
        );

        $data = $this->Nasional->getData_RekapPAK($dash_params);
        return response()->json($data);
    }

    public function rekapPAK_excel(Request $request)
    {
        $nama = 'Nasional';
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

    	return Excel::download(new PelayananPakExport($bulan,$tahun), 'PAK_'.$nama.'_'.$bulan.'-'.$tahun.'.xlsx');
    }

    public function rekapUKK() {
        return view('backend.scope.pusat.rekapitulasi_data.pembinaan_ukk');
    }

    public function getRekapUKK(Request $request)
    {
        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
        );

        $data = $this->Nasional->getData_RekapUKK($dash_params);
        return response()->json($data);
    }

    public function rekapUKK_excel(Request $request)
    {
        $nama = 'Nasional';
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

    	return Excel::download(new PembinaanUkkExport($bulan,$tahun), 'UKK_'.$nama.'-'.$tahun.'.xlsx');
    }

    public function rekapKerjas()
    {
        return view('backend.scope.pusat.rekapitulasi_data.pembinaan_kerjas');
    }

    public function getRekapKerjas(Request $request)
    {
        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
        );

        $data = $this->Nasional->getData_RekapKerjas($dash_params);
        return response()->json($data);
    }

    public function rekapKerjas_excel(Request $request)
    {
        $nama = 'Nasional';
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

    	return Excel::download(new PembinaanKerjasExport($bulan,$tahun), 'Perusahaan_'.$nama.'-'.$tahun.'.xlsx');
    }

    public function rekapFisikPKM()
    {
        return view('backend.scope.pusat.rekapitulasi_data.fisik_pkm');
    }

    public function getRekapFisik(Request $request)
    {

        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
        );

        $data = $this->Nasional->getData_RekapFisik($dash_params);
        return response()->json($data);
    }

    public function RekapFisikPKM_excel(Request $request)
    {
        $nama = 'Nasional';
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

    	return Excel::download(new FisikPkmExport($bulan,$tahun), 'Aktivitas Fisik_'.$nama.'-'.$tahun.'.xlsx');
    }

    public function rekapKebjas()
    {
        return view('backend.scope.pusat.rekapitulasi_data.kebjas');
    }

    public function getRekapKebjas(Request $request)
    {
        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
        );

        $data = $this->Nasional->getData_RekapKebjas($dash_params);
        return response()->json($data);
    }

    public function RekapKebjas_excel(Request $request)
    {
        $nama = 'Nasional';
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

        return Excel::download(new KebjasExport($bulan,$tahun), 'Kebugaran Jasmani_'.$nama.'_'.$bulan.'-'.$tahun.'.xlsx');
    }

    public function RekapKelga()
    {
        return view('backend.scope.pusat.rekapitulasi_data.kelga');
    }

    public function getRekapKelga(Request $request)
    {

        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
        );

        $data = $this->Nasional->getData_RekapKelga($dash_params);
        return response()->json($data);
    }

    public function RekapKelga_excel(Request $request)
    {

        $nama = 'Nasional';
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');

        return Excel::download(new KelgaExport($bulan,$tahun), 'Kelompok Olahraga_'.$nama.'_'.$bulan.'-'.$tahun.'.xlsx');
    }

    public function rekapPelKesga()
    {
        return view('backend.scope.pusat.rekapitulasi_data.pelkesga');
    }

    public function getrekapPelKesga(Request $request)
    {

        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
        );

        $data = $this->Nasional->getData_RekapPelKesga($dash_params);
        return response()->json($data);
    }

    public function RekapPelKesga_excel(Request $request)
    {

        $nama = 'Nasional';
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
