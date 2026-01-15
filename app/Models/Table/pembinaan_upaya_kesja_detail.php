<?php

namespace App\Models\Table;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class pembinaan_upaya_kesja_detail extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = "upaya_kesehatan_kerjas";
    protected $primaryKey = 'id';

    public function puskesmas()
    {
        return $this->belongsTo(\Scope\Puskesmas::class, 'puskesmas_id', 'id');
    }

    public function tipe_id()
    {
        return $this->belongsTo(\Table\pembinaan_upaya_kesja::class, 'tipe_id', 'id');
    }

}
