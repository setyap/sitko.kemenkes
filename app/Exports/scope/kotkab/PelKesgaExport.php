<?php

namespace App\Exports\scope\kotkab;

use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\Scope\Kotkab;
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
        $this->Kotkab = new Kotkab();
        $this->userDataClass = new UserData();
    }

    public function view() : View
    {
        $kabupaten_id = Auth::user()->kabupaten_id;

        $tahun = $this->tahun;
        $bulan = $this->bulan;

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            'kabupaten_id' => $kabupaten_id,
        );

        $data_user = $this->userDataClass->getData_kotkab($kabupaten_id);
        $data = $this->Kotkab->getData_RekapPelKesga($dash_params);

        $data_arr = [
            'user' => $data_user,
            'pak' => $data,
            'tahun' => $tahun,
            'bulan' => $bulan,
        ];
        // dd($data_arr);

        return view('backend.scope.kotkab.rekapitulasi_data.pelkesga_pdf', $data_arr);
    }
}
