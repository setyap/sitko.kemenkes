<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tb_pkm_olahraga extends Model
{
    use HasFactory;
    protected $table = 'tb_pkm_olahragas';
    protected $primaryKey = 'id';
    protected $fillable = ['id'];
}
