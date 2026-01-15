<?php

namespace App\Exports\scope\pusat;

use App\Models\Scope\Nasional;
use App\Models\UserData;
use Maatwebsite\Excel\Concerns\FromCollection;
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
        $this->Nasional = new Nasional();
        $this->userDataClass = new UserData();
    }

    public function view(): View
    {
        $tahun = $this->tahun;
        $bulan = $this->bulan;

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
        );

        $data_skrining = $this->Nasional->get_DataSkrining($dash_params);
        $nama = 'Nasional';

        $data_arr = [
            'nama' => $nama,
            'data_skrining' => $data_skrining,
            'tahun' => $tahun,
            'bulan' => $bulan,
        ];

        return view('backend.scope.pusat.skrining_kesehatan_pekerja_pdf', $data_arr);
    }
}
