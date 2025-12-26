<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class TblKerusakanPeralatan extends Model
{
    use HasUuids;

    protected $table = 'tbl_kerusakanperalatans';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'gambar_id',
        'nama_peralatan',
        'scenario_kerusakan',
        'status_kerusakan',
        'lokasi_peralatan',
        'scenario_perbaikan',
        'status_perbaikan',
        'nama_pengguna',
    ];

    // Relasi: kerusakanperalatan punya 1 gambar
    public function gambar()
    {
        return $this->belongsTo(tbl_gambar::class, 'gambar_id', 'id');
    }
}
