<?php

namespace App\Models\Table;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ukk extends Model
{
    use HasFactory;

    protected $table = 'ukks';
    protected $primaryKey = 'id';
    protected $guarded = ['id'];

}
