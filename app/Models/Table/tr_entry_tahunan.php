<?php

namespace App\Models\Table;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tr_entry_tahunan extends Model
{
    use HasFactory;
    protected $table = 'tr_entry_tahunan';
    protected $primaryKey = 'id';
    // protected $fillable = ['*'];
    protected $guarded = ['id'];
}
