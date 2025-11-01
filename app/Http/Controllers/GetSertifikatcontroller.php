<?php

namespace App\Http\Controllers;

use App\Models\ModulAcara;
use Illuminate\Http\Request;
use App\Models\PresensiAcara;
use App\Helpers\StorageHelper;
use App\Models\PendaftaranAcara;

class GetSertifikatcontroller extends Controller
{

    public static function getSertif($id)
    {

        $user = auth()->user();

        if ($user->role !== 'peserta') {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak, harus akun peserta.',
            ], 403);
        }

        $event = ModulAcara::where('id', $id)->first();
        if (!$event) {
            return response()->json(['status' => false, 'message' => 'Event tidak ditemukan'], 404);
        }

        $pendaftaran = PendaftaranAcara::where('modul_acara_id', $event->id)->where('user_id', $user->id)->first();

        if (!$pendaftaran) {
            return response()->json(['status' => false, 'message' => 'Anda belum terdaftar di event ini'], 403);
        }

        $Absen = PresensiAcara::where('modul_acara_id', $event->id)
            ->where('user_id', $user->id)
            ->where('pendaftaran_acara_id', $pendaftaran->id)
            ->first();

        if (!$Absen) {
            return response()->json(['status' => false, 'message' => 'Anda belum melakukan Absensi'], 400);
        }

        $now = now();
        if ($event->mdl_acara_selesai && $now->lt($event->mdl_acara_selesai)) {
            return response()->json(['success' => false, 'message' => 'Gagal mendapatkan data sertifikat, Acara belum selesai.',], 400);
        }

        return response()->json([
            'status' => true,
            'message' => 'Sukses mendapatkan data sertifikat',
            'data' => [
                'id_acara' => $event->id,
                'nama_acara' => $event->mdl_nama,
                'tanggal_acara' => $event->mdl_acara_mulai,
                'nama_peserta' => $user->name,
                'no_sertifikat' => $pendaftaran->no_sertifikat,
                'base_template_sertifikat' => StorageHelper::getStorageUrl($event->mdl_template_sertifikat),
            ]
        ]);
    }
}
