<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;

class tbl_gambar extends Model
{
    
    use HasUuids;

    protected $table = 'tbl_gambars';

    public $incrementing = false;     // karena bukan angka auto increment
    protected $keyType = 'string';    // id berupa string UUID

    protected $fillable = [
        'nama_gambar',
        'path'
    ];

}
