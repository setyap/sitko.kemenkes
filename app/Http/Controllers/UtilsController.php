<?php

namespace App\Http\Controllers;

use App\Models\m_utility;
use App\Models\Scope\Puskesmas;
use App\Models\Table\Ukk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

use DB;
use Symfony\Component\HttpFoundation\Response;

class UtilsController extends Controller
{
    public function __construct()
    {
        $this->Util = new m_utility();
    }

    public function boost()
    {
        Artisan::call('cache:clear');
        Artisan::call('route:clear');
        Artisan::call('config:clear');
        Artisan::call('view:clear');

        Artisan::call('config:cache');
        Artisan::call('view:cache');
        Artisan::call('route:cache');


        dd('OK');
    }

    public function boost2()
    {
        Artisan::call('cache:clear');
        dd('Cache Cleared');
    }

    public function optimize() {
        try {
            // Artisan::call('optimize', ['--quiet' => true, '--force' => true]);
            Artisan::call('optimize');
            dd('Optimize Done');
        } catch(Exception $e) {
            print_r($e);
        }
    }

    public function get_data(Request $request)
    {
        $tahun = $request->get('tahun');
        $bulan = $request->get('bulan');
        $new_data = array();

        if (!$tahun || !$bulan) {
            $respone = [
                'code' => 400,
                'message' => 'Bad Request : Invalid request',
            ];
            return response()->json($respone, 400); 
        }
        
        $dash_params = array(
            'tahun' => $tahun,
            'bulan' => $bulan,
        );

        $get_data1 = $this->Util->getData1($dash_params);
        $get_data2 = $this->Util->getData2($dash_params);

        $new_data = [
            'total_puskesmas' => $get_data1['total_pkm'],
            'total_point1' => $get_data1['total_point1'],
            'total_point2' => $get_data2['total_point2'],
        ];

        $respone = [
            'code'=> 200,
            'message'=> 'Data Available',
            'data'=> $new_data,
        ];

        // dd($new_data);
        return response()->json($respone,200);
    }
}