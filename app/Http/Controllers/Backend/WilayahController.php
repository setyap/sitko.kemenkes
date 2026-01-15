<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Scope\Kotkab;
use App\Models\Scope\Puskesmas;
use Illuminate\Http\Request;

use App\Models\Wilayah\wil_kecamatan;

class WilayahController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    public function getKabupaten_byidprov(Request $request)
    {
        $id = $request->get('id');

        $getData = Kotkab::where('provinsi_id', $id)->get();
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
    public function getPuskesmas_byidkotkab(Request $request)
    {
        $id = $request->get('id');

        $getData = Puskesmas::where('id_kabupaten', $id)->get();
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

    public function getKecamatan_byidkab(Request $request)
    {
        // $opt='<option disabled selected>-- Pilih Kecamatan --</option>';
        $opt='';
        $id_kab = $request->input('id_kab');
        // dd($id_kab);

        $data = wil_kecamatan::where('kabupaten_id', $id_kab)
            ->get();

        if (count($data)) {
            $data_arr = $data->toArray();

            $r = array(
                'success' => true,
                'msg'=>'Data tersedia',
                'data' => $data_arr,
            );
        } else {
            $r = array(
                'success' => false,
                'msg'=>'Data tidak tersedia',
            );
        }

        // print_r($save);
        return response()->json($r);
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
