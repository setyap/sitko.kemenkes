<?php

namespace App\Exports\scope\puskesmas;

use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\Scope\Puskesmas;
use App\Models\Table\pkm_olahraga_internals;
use App\Models\UserData;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Auth;

class FisikPkmExport implements FromView,ShouldAutoSize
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

        $where =[
            'puskesmas_id' => $id_puskesmas,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ];

        $select = [
            'tahun',
            'bulan',
            'peregangan_type',
            'peregangan_jumlah_peserta',
            'peregangan_total_pegawai',
            'senam_type',
            'senam_jumlah_peserta',
            'bina_ukur_satukali',
            'bina_ukur_duakali',
            'bina_ukur_tigakali',
            'bina_ukur_empatkali',
        ];

        $get_data = pkm_olahraga_internals::select($select)->where($where)->get()->first();

        if ($get_data) {
            $data['senam_type'] = $get_data->senam_type;
            $data['peregangan_type'] = $get_data->peregangan_type ?? 0;
            $data['peregangan_jumlah_peserta'] = $get_data->peregangan_jumlah_peserta ?? 0;
            $data['peregangan_total_pegawai'] = $get_data->peregangan_total_pegawai ?? 0;
            $data['senam_jumlah_peserta'] = $get_data->senam_jumlah_peserta ?? 0;
            $data['bina_ukur_satukali'] = $get_data->bina_ukur_satukali ?? 0;
            $data['bina_ukur_duakali'] = $get_data->bina_ukur_duakali ?? 0;
            $data['bina_ukur_tigakali'] = $get_data->bina_ukur_tigakali ?? 0;
            $data['bina_ukur_empatkali'] = $get_data->bina_ukur_empatkali ?? 0;
            $data['bina_ukur_empatkali'] = $get_data->bina_ukur_empatkali ?? 0;
        } else {
            $data =[
            ];
        }

        $data_arr = [
            'pkm' => $data_pkm,
            'pak' => $data,
            'tahun' => $tahun,
            'bulan' => $bulan,
        ];
        // dd($data_arr);

        return view('backend.scope.puskesmas.rekapitulasi_data.fisik_pkm_pdf', $data_arr);
    }
}
