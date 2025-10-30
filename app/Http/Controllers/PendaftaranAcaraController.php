<?php

namespace App\Http\Controllers;

use App\Models\ModulAcara;
use App\Models\PendaftaranAcara;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PendaftaranAcaraController extends Controller
{
    /**
     * Daftar ke event (POST /events/{slug}/register)
     */
    public function daftar(Request $request, $slug)
    {
        try {
            $user = $request->user();

            // Cari event berdasarkan slug
            $event = ModulAcara::where('mdl_slug', $slug)->first();

            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found',
                ], 404);
            }

            // Check apakah user sudah terdaftar
            $sudahDaftar = PendaftaranAcara::isUserRegistered($user->id, $event->id);
            if ($sudahDaftar) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are already registered for this event',
                ], 400);
            }

            // Check apakah pendaftaran masih dibuka
            if (!$event->isPendaftaranTerbuka()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Registration is closed',
                    'data' => [
                        'pendaftaran_mulai' => $event->mdl_pendaftaran_mulai,
                        'pendaftaran_selesai' => $event->mdl_pendaftaran_selesai,
                    ],
                ], 400);
            }

            // Check apakah event sudah penuh
            if ($event->isPenuh()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event is full',
                    'data' => [
                        'max_peserta' => $event->mdl_maks_peserta_eksternal,
                        'jumlah_peserta' => $event->jumlah_peserta,
                    ],
                ], 400);
            }

            // Proses pendaftaran
            $pendaftaran = PendaftaranAcara::create([
                'modul_acara_id' => $event->id,
                'user_id' => $user->id,
                'metode_daftar' => 'self',
                'waktu_daftar' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Successfully registered for the event',
                'data' => [
                    'pendaftaran' => [
                        'id' => $pendaftaran->id,
                        'waktu_daftar' => $pendaftaran->waktu_daftar,
                        'event' => [
                            'id' => $event->id,
                            'slug' => $event->mdl_slug,
                            'nama' => $event->mdl_nama,
                            'lokasi' => $event->mdl_lokasi,
                            'acara_mulai' => $event->mdl_acara_mulai,
                            'acara_selesai' => $event->mdl_acara_selesai,
                        ],
                    ],
                ],
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to register for event',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Dapatkan daftar event yang sudah didaftarkan user (GET /my-registrations)
     */
    public function myRegistrations(Request $request)
    {
        try {
            $user = $request->user();

            $registrations = PendaftaranAcara::with(['modulAcara'])
                ->byUser($user->id)
                ->orderBy('waktu_daftar', 'desc')
                ->get()
                ->map(function ($pendaftaran) {
                    $event = $pendaftaran->modulAcara;
                    return [
                        'id' => $pendaftaran->id,
                        'waktu_daftar' => $pendaftaran->waktu_daftar,
                        'metode_daftar' => $pendaftaran->metode_daftar,
                        'has_doorprize' => $pendaftaran->has_doorprize,
                        'no_sertifikat' => $pendaftaran->no_sertifikat,
                        'event' => [
                            'id' => $event->id,
                            'kode' => $event->mdl_kode,
                            'slug' => $event->mdl_slug,
                            'nama' => $event->mdl_nama,
                            'deskripsi' => $event->mdl_deskripsi,
                            'kategori' => $event->mdl_kategori,
                            'tipe' => $event->mdl_tipe,
                            'lokasi' => $event->mdl_lokasi,
                            'acara_mulai' => $event->mdl_acara_mulai,
                            'acara_selesai' => $event->mdl_acara_selesai,
                            'banner' => $event->mdl_banner_acara,
                            'status' => $event->mdl_status,
                        ],
                    ];
                });

            return response()->json([
                'success' => true,
                'message' => 'Successfully retrieved registrations',
                'data' => [
                    'registrations' => $registrations,
                    'total' => $registrations->count(),
                ],
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve registrations',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Batalkan pendaftaran event (DELETE /registrations/{id})
     */
    public function cancelRegistration(Request $request, $id)
    {
        try {
            $user = $request->user();

            // Cari pendaftaran
            $pendaftaran = PendaftaranAcara::with('modulAcara')->find($id);

            if (!$pendaftaran) {
                return response()->json([
                    'success' => false,
                    'message' => 'Registration not found',
                ], 404);
            }

            // Check apakah pendaftaran milik user
            if ($pendaftaran->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to cancel this registration',
                ], 403);
            }

            // Check apakah event sudah dimulai
            $event = $pendaftaran->modulAcara;
            if (now()->greaterThan($event->mdl_acara_mulai)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot cancel registration for event that has already started',
                ], 400);
            }

            // Hapus pendaftaran
            $pendaftaran->delete();

            return response()->json([
                'success' => true,
                'message' => 'Successfully cancelled registration',
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel registration',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get detail pendaftaran (GET /registrations/{id})
     */
    public function show(Request $request, $id)
    {
        try {
            $user = $request->user();

            $pendaftaran = PendaftaranAcara::with(['modulAcara'])->find($id);

            if (!$pendaftaran) {
                return response()->json([
                    'success' => false,
                    'message' => 'Registration not found',
                ], 404);
            }

            // Check apakah pendaftaran milik user
            if ($pendaftaran->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to view this registration',
                ], 403);
            }

            $event = $pendaftaran->modulAcara;

            return response()->json([
                'success' => true,
                'message' => 'Successfully retrieved registration',
                'data' => [
                    'pendaftaran' => [
                        'id' => $pendaftaran->id,
                        'waktu_daftar' => $pendaftaran->waktu_daftar,
                        'metode_daftar' => $pendaftaran->metode_daftar,
                        'has_doorprize' => $pendaftaran->has_doorprize,
                        'no_sertifikat' => $pendaftaran->no_sertifikat,
                        'event' => [
                            'id' => $event->id,
                            'kode' => $event->mdl_kode,
                            'slug' => $event->mdl_slug,
                            'nama' => $event->mdl_nama,
                            'deskripsi' => $event->mdl_deskripsi,
                            'kategori' => $event->mdl_kategori,
                            'tipe' => $event->mdl_tipe,
                            'lokasi' => $event->mdl_lokasi,
                            'latitude' => $event->mdl_latitude,
                            'longitude' => $event->mdl_longitude,
                            'pendaftaran_mulai' => $event->mdl_pendaftaran_mulai,
                            'pendaftaran_selesai' => $event->mdl_pendaftaran_selesai,
                            'acara_mulai' => $event->mdl_acara_mulai,
                            'acara_selesai' => $event->mdl_acara_selesai,
                            'banner' => $event->mdl_banner_acara,
                            'status' => $event->mdl_status,
                            'max_peserta' => $event->mdl_maks_peserta_eksternal,
                            'jumlah_peserta' => $event->jumlah_peserta,
                        ],
                    ],
                ],
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve registration',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
