<?php

namespace App\Models\Table;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pembinaan_haji extends Model
{
    use HasFactory;
    protected $table = "pkm_pembinaan_hajis";
    protected $primaryKey = 'id';
}
