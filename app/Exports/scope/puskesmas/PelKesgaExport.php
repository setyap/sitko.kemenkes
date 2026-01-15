<?php

namespace App\Exports\scope\puskesmas;

use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\Scope\Puskesmas;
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
        $this->Puskesmas = new Puskesmas();
        $this->userDataClass = new UserData();
    }

    public function view() : View
    {
        $id_puskesmas = Auth::user()->puskesmas_id;

        $tahun = $this->tahun;
        $bulan = $this->bulan;

        $data_pkm = $this->userDataClass->getData_pkm($id_puskesmas);

        $new_data = [
            'cidera_olahraga' => 0,
            'edukasi_bbtt' => 0,
        ];

        $where =[
            'puskesmas_id' => $id_puskesmas,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        $select = [
            'bulan',
            'tahun',
            'cidera_olahraga',
            'edukasi_bbtt',
        ];

        $get_data = pelayanan_kesorga::select($select)->where($where)->get()->first();

        // dd($get_data->first());
        if ($get_data) {
            $new_data['cidera_olahraga'] = $get_data->cidera_olahraga ?? 0;
            $new_data['edukasi_bbtt'] = $get_data->edukasi_bbtt ?? 0;
        }

        $data_arr = [
            'pkm' => $data_pkm,
            'pak' => $new_data,
            'tahun' => $tahun,
            'bulan' => $bulan,
        ];
        // dd($data_arr);

        return view('backend.scope.puskesmas.rekapitulasi_data.pelkesga_pdf', $data_arr);
    }
}
