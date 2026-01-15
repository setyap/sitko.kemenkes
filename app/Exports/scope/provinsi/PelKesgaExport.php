<?php

namespace App\Exports\scope\provinsi;

use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\Scope\provinsi;
use App\Models\Table\pelayanan_kesorga;
use App\Models\UserData;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Auth;

class PelKesgaExport implements FromView,ShouldAutoSize
{
    use Exportable;

    protected $bulan;
    protected $tahun;

    public function __construct($bulan,$tahun)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
        $this->Provinsi = new Provinsi();
        $this->userDataClass = new UserData();
    }

    public function view() : View
    {
        $provinsi_id = Auth::user()->provinsi_id;

        $tahun = $this->tahun;
        $bulan = $this->bulan;

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            'provinsi_id' => $provinsi_id,
        );

        $data_user = $this->userDataClass->getData_provinsi($provinsi_id);
        $data = $this->Provinsi->getData_RekapPelKesga($dash_params);

        $data_arr = [
            'user' => $data_user,
            'pak' => $data,
            'tahun' => $tahun,
            'bulan' => $bulan,
        ];
        // dd($data_arr);

        return view('backend.scope.provinsi.rekapitulasi_data.pelkesga_pdf', $data_arr);
    }
}
