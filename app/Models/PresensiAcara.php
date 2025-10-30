<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresensiAcara extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'presensi_acara';

    // Primary key
    protected $primaryKey = 'id';

    // Kolom yang boleh diisi (mass assignable)
    protected $fillable = [
        'modul_acara_id',
        'user_id',
        'waktu_absen',
        'status',
        'latitude',
        'longitude',
    ];

    // Cast tipe data
    protected $casts = [
        'waktu_absen' => 'datetime',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    /**
     * Relasi ke tabel modul_acara
     */
    public function modulAcara()
    {
        return $this->belongsTo(ModulAcara::class, 'modul_acara_id');
    }

    /**
     * Relasi ke tabel users
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
