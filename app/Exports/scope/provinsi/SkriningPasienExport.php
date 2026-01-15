<?php

namespace App\Exports\scope\provinsi;

use App\Models\Scope\Provinsi;
use App\Models\UserData;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Auth;

class SkriningPasienExport implements FromView, ShouldAutoSize
{
    use Exportable;

    protected $bulan;
    protected $tahun;

    public function __construct($bulan, $tahun)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
        $this->Provinsi = new Provinsi();
        $this->userDataClass = new UserData();
    }

    public function view(): View
    {
        $provinsi_id = Auth::user()->provinsi_id;
        $tahun = $this->tahun;
        $bulan = $this->bulan;

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            // 'puskesmas_id' => $provinsi_id,
        );

        $data_user = $this->userDataClass->getData_provinsi($provinsi_id);
        $data_skrining = $this->Provinsi->get_DataSkriningPasien($dash_params);
        $nama = $data_user->nama;
        // $data_pkm = $this->userDataClass->getData_pkm($this->id_puskesmas);


        $data_arr = [
            'user' => $data_user,
            'data_skrining' => $data_skrining,
            'tahun' => $tahun,
            'bulan' => $bulan,
        ];
        // dd($data_arr);

        return view('backend.scope.provinsi.skrining_kesehatan_pasien_pdf', $data_arr);
    }
}
