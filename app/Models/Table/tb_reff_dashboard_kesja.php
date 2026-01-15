<?php

namespace App\Models\Table;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tb_reff_dashboard_kesja extends Model
{
    use HasFactory;
    protected $table = 'tb_reff_dashboard_kesja';
    protected $primaryKey = 'id';
    // protected $fillable = ['*'];
    protected $guarded = ['id'];

    const CREATED_AT = 'create_date';
    const UPDATED_AT = 'update_date';
}
