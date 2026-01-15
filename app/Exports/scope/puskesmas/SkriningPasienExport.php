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

class SkriningPasienExport implements FromView,ShouldAutoSize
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
        $data_skrining = $this->Puskesmas->get_DataSkrining($dash_params);
        $pkm = $data_pkm->nama_fasyankes;

        $data_arr = [
            'pkm' => $data_pkm,
            'data_skrining' => $data_skrining,
            'tahun' => $tahun,
            'bulan' => $bulan,
        ];
        // dd($data_arr);

        return view('backend.scope.puskesmas.skrining_kesehatan_pdf', $data_arr);
    }
}
