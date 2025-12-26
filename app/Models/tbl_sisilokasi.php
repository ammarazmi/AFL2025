<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class tbl_sisilokasi extends Model
{
    use HasUuids;

    protected $table = 'tbl_sisilokasis';

    public $incrementing = false;     // karena bukan angka auto increment
    protected $keyType = 'string';    // id berupa string UUID

    protected $fillable = [
        'nama_sisilokasi'
    ];
}
