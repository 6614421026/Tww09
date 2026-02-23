<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Idol extends Model
{
    use HasFactory;

    protected $fillable = [
        'idl_name',
        'idl_age',
        'idl_position',
        'idl_nation',
        'idl_bnd_id'
    ];

    public function band()
    {
        return $this->belongsTo(Band::class, 'idl_bnd_id');
    }
}