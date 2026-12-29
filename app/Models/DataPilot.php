<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataPilot extends Model
{
    protected $table = 'data_pilot';

    protected $fillable = [
        'user_id',
        'nomor_lisensi',
        'nama',
        'pangkat',
        'jenis_lisensi',
        'jam_terbang',
        'no_hp',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
