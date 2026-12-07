<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $fillable = [
        'user_id',
        'tanggal',
        'jenis_shift',
        'jam_masuk',
        'jam_keluar',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date:Y-m-d',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function absensi()
    {
        return $this->hasOne(Absensi::class);
    }

    public function isOnCall(): bool
    {
        $ket = strtolower((string) $this->keterangan);
        return $this->jenis_shift === 'oncall'
            || str_contains($ket, 'on call')
            || str_contains($ket, 'on-call')
            || str_contains($ket, 'oncall');
    }
}
