<?php

namespace App\Exports\scope\puskesmas;

use Maatwebsite\Excel\Concerns\FromCollection;

use App\Models\Scope\Puskesmas;
use App\Models\UserData;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Auth;

class PembinaanKerjasExport implements FromView,ShouldAutoSize
{
    use Exportable;

    protected $bulan;
    protected $tahun;

    public function __construct($bulan,$tahun)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
        $this->Puskesmas = new Puskesmas();
        $this->userDataClass = new UserData();
    }

    public function view() : View
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $tahun = $this->tahun;
        $bulan = $this->bulan;

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            'puskesmas_id' => $id_puskesmas,
        );

        $data_pkm = $this->userDataClass->getData_pkm($id_puskesmas);
        $data = $this->Puskesmas->getData_RekapKerjas($dash_params);

        $data_arr = [
            'pkm' => $data_pkm,
            'pak' => $data,
            'tahun' => $tahun,
            'bulan' => $bulan,
        ];
        // dd($data_arr);

        return view('backend.scope.puskesmas.rekapitulasi_data.pembinaan_kerjas_pdf', $data_arr);
    }
}
