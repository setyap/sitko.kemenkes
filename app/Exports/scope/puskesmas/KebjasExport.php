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
use DB;

class KebjasExport implements FromView,ShouldAutoSize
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

        $data_pkm_profile = DB::table('pkm_profiles')->where('puskesmas_id', $id_puskesmas)->first();
        $data_pkm = $this->userDataClass->getData_pkm($id_puskesmas);
        $data = $this->Puskesmas->getData_RekapKebjas($dash_params);

        $bina_haji = isset($data_pkm_profile->membina_calon_haji) ? $data_pkm_profile->membina_calon_haji : '0';

        $data_arr = [
            'pkm' => $data_pkm,
            'pak' => $data,
            'tahun' => $tahun,
            'bulan' => $bulan,
            'bina_haji' => $bina_haji,
        ];
        // dd($data_arr);

        return view('backend.scope.puskesmas.rekapitulasi_data.kebjas_pdf', $data_arr);
    }
}
