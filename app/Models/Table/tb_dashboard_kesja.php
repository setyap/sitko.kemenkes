<?php

namespace App\Models\table;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Auth;

class tb_dashboard_kesja extends Model {
    use HasFactory;


    protected $table = 'tb_dashboard_kesja';
    protected $primaryKey = 'id';
    // protected $fillable = ['*'];
    // protected $fillable = [

    //     'provinsi_id',
    //     'kabupaten_id',
    //     'puskesmas_id',
    //     'bulan',
    //     'tahun',
    //     'scope',
    //     'pkm_indikator_1',
    //     'pkm_indikator_2',
    //     'pkm_indikator_3',
    //     'pkm_indikator_4',
    //     'pkm_indikator_5',
    //     'pkm_indikator_6',
    //     'pkm_indikator_7',
    //     'pkm_indikator_8',
    //     'pkm_indikator_9',
    //     'pkm_indikator_10',
    //     'pkm_indikator_11',
    //     'pkm_indikator_12',
    //     'pkm_indikator_13',
    //     'level',
    //     'jumlah',

    // ];
    protected $guarded = ['id'];
    // protected $attributes = [
    //     'provinsi_id' => $userData->provinsi_id,
    //     'kabupaten_id' => $userData->kabupaten_id,
    //     'puskesmas_id' => $userData->puskesmas_id,
    //     'create_by' => $userData->id,
    //     'update_by' => $userData->id,
    //     'delete_by' => $userData->id,
    // ];

    const CREATED_AT = 'create_date';
    const UPDATED_AT = 'update_date';

    // protected static function booted() {
    //     static::creating(function ($model) {
    //         // set default value attributes
    //         // passing data to auth data
    //         $userData = Auth::user();
    //         $model->provinsi_id = $userData->provinsi_id;
    //         $model->kabupaten_id = $userData->kabupaten_id;
    //         $model->puskesmas_id = $userData->puskesmas_id;
    //         $model->create_by = $userData->id;
    //         $model->update_by = $userData->id;
    //         $model->delete_by = $userData->id;
    //     });
    // }
}
