<?php

namespace App\Models;

use App\Models\Scope\Kotkab;
use App\Models\Scope\Provinsi;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scope\Puskesmas;
use DB;

class UserData extends Model {
    // use HasFactory;

    function getData_pkm($id_puskesmas) {
        $data = Puskesmas::where('id', $id_puskesmas)->first();

        if ($data) {
            return $data;
        }

        return false;
    }

    function getData_kotkab($id_kabupaten) {
        $data = Kotkab::where('id', $id_kabupaten)->first();

        if ($data) {
            return $data;
        }

        return false;
    }

    public function getData_provinsi($id_provinsi)
    {
        $data = Provinsi::where('id', $id_provinsi)->first();

        if ($data) {
            return $data;
        }

        return false;
    }
}
