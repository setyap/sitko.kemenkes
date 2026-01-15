<?php

namespace App\Models\Table;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class pkm_pembinaan_masyarakat extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = "pkm_pembinaan_masyarakats";
    protected $primaryKey = 'id';

    public function puskesmas()
    {
        return $this->belongsTo(\Scope\Puskesmas::class, 'puskesmas_id', 'id');
    }
}
