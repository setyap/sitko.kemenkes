<?php

namespace App\Exports\scope\kotkab;

use Maatwebsite\Excel\Concerns\FromCollection;

use App\Models\Scope\Kotkab;
use App\Models\UserData;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Auth;

class SkriningPekerjaExport implements FromView, ShouldAutoSize
{
    use Exportable;

    protected $bulan;
    protected $tahun;

    public function __construct($bulan, $tahun)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
        $this->Kotkab = new Kotkab();
        $this->userDataClass = new UserData();
    }

    public function view(): View
    {
        $kabupaten_id = Auth::user()->kabupaten_id;
        $tahun = $this->tahun;
        $bulan = $this->bulan;

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
            // 'puskesmas_id' => $kabupaten_id,
        );

        $data_user = $this->userDataClass->getData_kotkab($kabupaten_id);
        $data_skrining = $this->Kotkab->get_DataSkrining($dash_params);
        $nama = $data_user->nama_fasyankes;
        // $data_pkm = $this->userDataClass->getData_pkm($this->id_puskesmas);


        $data_arr = [
            'user' => $data_user,
            'data_skrining' => $data_skrining,
            'tahun' => $tahun,
            'bulan' => $bulan,
        ];
        // dd($data_arr);

        return view('backend.scope.kotkab.skrining_kesehatan_pekerja_pdf', $data_arr);
    }
}