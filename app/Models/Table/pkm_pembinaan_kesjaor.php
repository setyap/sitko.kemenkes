<?php

namespace App\Models\Table;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class pkm_pembinaan_kesjaor extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = "pkm_olahraga_eksternals";
    protected $primaryKey = 'id';

    public function puskesmas()
    {
        return $this->belongsTo(\Scope\Puskesmas::class, 'puskesmas_id', 'id');
    }
}
