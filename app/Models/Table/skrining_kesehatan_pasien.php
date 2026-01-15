<?php

namespace App\Models\Table;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class skrining_kesehatan_pasien extends Model
{
    use HasFactory;

    protected $table = 'tr_skrining_kesehatan_pasien';
    protected $primaryKey = 'id';
    protected $guarded = ['id'];
}
