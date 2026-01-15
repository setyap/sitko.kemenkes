<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tb_pkm_kerja extends Model
{
    use HasFactory;
    protected $table = 'tb_pkm_kerjas';
    protected $primaryKey = 'id';
    protected $fillable = ['id'];
}
