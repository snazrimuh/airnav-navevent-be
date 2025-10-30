<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendaftaranAcara extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'pendaftaran_acara';

    // Primary key
    protected $primaryKey = 'id';

    // Kolom yang boleh diisi (mass assignable)
    protected $fillable = [
        'modul_acara_id',
        'user_id',
        'metode_daftar',
        'waktu_daftar',
        'has_doorprize',
        'no_sertifikat',
    ];

    // Cast tipe data
    protected $casts = [
        'waktu_daftar' => 'datetime',
        'has_doorprize' => 'boolean',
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

    /**
     * Relasi ke tabel presensi_acara
     */
    public function presensi()
    {
        return $this->hasMany(PresensiAcara::class, 'pendaftaran_acara_id');
    }

    /**
     * Scope untuk filter berdasarkan user
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope untuk filter berdasarkan event
     */
    public function scopeByEvent($query, $eventId)
    {
        return $query->where('modul_acara_id', $eventId);
    }

    /**
     * Check apakah user sudah terdaftar di event tertentu
     */
    public static function isUserRegistered($userId, $eventId)
    {
        return self::where('user_id', $userId)
            ->where('modul_acara_id', $eventId)
            ->exists();
    }
}
