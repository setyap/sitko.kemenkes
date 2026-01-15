<?php

namespace App\Models\Table;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tr_entry_tahunan_dtl extends Model
{
    use HasFactory;
    protected $table = 'tr_entry_tahunan_dtl';
    protected $primaryKey = 'id';
    // protected $fillable = ['*'];
    protected $guarded = ['id'];
}
