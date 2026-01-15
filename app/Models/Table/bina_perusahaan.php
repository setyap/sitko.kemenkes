<?php

namespace App\Models\Table;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class bina_perusahaan extends Model
{
    use HasFactory;

    protected $table = 'bina_kerjas';
    protected $primaryKey = 'id';
    protected $guarded = ['id'];
}
