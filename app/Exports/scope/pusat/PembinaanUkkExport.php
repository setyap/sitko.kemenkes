<?php

namespace App\Exports\scope\pusat;

use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\Scope\Nasional;
use App\Models\UserData;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Auth;

class PembinaanUkkExport implements FromView,ShouldAutoSize
{
    use Exportable;

    protected $bulan;
    protected $tahun;

    public function __construct($bulan,$tahun)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
        $this->Nasional = new Nasional();
        $this->userDataClass = new UserData();
    }

    public function view() : View
    {

        $tahun = $this->tahun;
        $bulan = $this->bulan;

        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
        );

        $data_user = 'Nasional';
        $data = $this->Nasional->getData_RekapUKK($dash_params);

        $data_arr = [
            'user' => $data_user,
            'pak' => $data,
            'tahun' => $tahun,
            'bulan' => $bulan,
        ];
        // dd($data_arr);

        ini_set('memory_limit', '1024M');
        return view('backend.scope.pusat.rekapitulasi_data.pembinaan_ukk_pdf', $data_arr);
    }
}
