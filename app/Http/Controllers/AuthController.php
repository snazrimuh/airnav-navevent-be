<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Mail\OtpVerificationMail;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            // Log request untuk debugging
            Log::info('Register request received', $request->all());

            $user = User::create([
                'name' => $request->name,
                'username' => $request->username,
                'email' => $request->email,
                'telp' => $request->telp,
                'role' => $request->role ?? 'peserta',
                'password' => Hash::make($request->password),
            ]);

            $otpCode = $user->generateOtpCode();

            try {
                Mail::to($user->email)->send(new OtpVerificationMail($user, $otpCode));
                Log::info('OTP email sent successfully', ['user_id' => $user->id, 'email' => $user->email]);
            } catch (\Exception $mailException) {
                Log::error('Failed to send OTP email', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'error' => $mailException->getMessage()
                ]);
            }

            Log::info('User registered successfully', ['user_id' => $user->id, 'email' => $user->email]);

            return response()->json([
                'message' => 'Registrasi berhasil. Kode OTP telah dikirim ke email Anda. Periksa inbox dan folder spam.',
                'data' => [
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'email' => $user->email,
                    'role' => $user->role,
                    'otp_expires_at' => $user->otp_expires_at,
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Register error: ' . $e->getMessage());

            return response()->json([
                'message' => 'Error occurred',
            ], 404);
        }
    }

    public function verifyOtp(VerifyOtpRequest $request): JsonResponse
    {
        try {
            $user = User::where('email', $request->email)->first();

            if (!$user->isOtpValid($request->otp_code)) {
                return response()->json([
                    'message' => 'Kode OTP tidak valid atau sudah kedaluwarsa'
                ], 400);
            }

            $user->email_verified_at = now();
            $user->clearOtp();

            $token = $user->createToken('auth-token')->plainTextToken;

            return response()->json([
                'message' => 'Email berhasil diverifikasi. Selamat datang!',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'username' => $user->username,
                        'email' => $user->email,
                        'telp' => $user->telp,
                        'role' => $user->role,
                        'email_verified_at' => $user->email_verified_at,
                    ],
                    'access_token' => $token,
                    'token_type' => 'Bearer',
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Verifikasi gagal. Silakan coba lagi.'
            ], 500);
        }
    }

    public function resendOtp(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ], [
            'email.required' => 'Email wajib diisi',
            'email.exists' => 'Email tidak ditemukan'
        ]);

        try {
            $user = User::where('email', $request->email)->first();

            if ($user->email_verified_at) {
                return response()->json([
                    'message' => 'Email sudah terverifikasi'
                ], 400);
            }

            $otpCode = $user->generateOtpCode();

            Mail::to($user->email)->send(new OtpVerificationMail($user, $otpCode));

            return response()->json([
                'message' => 'Kode OTP baru telah dikirim ke email Anda'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengirim ulang OTP. Silakan coba lagi.'
            ], 500);
        }
    }

    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $loginField = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

            $credentials = [
                $loginField => $request->login,
                'password' => $request->password
            ];

            if (!Auth::attempt($credentials)) {
                return response()->json([
                    'message' => 'Email/username atau password salah'
                ], 404);
            }

            $user = Auth::user();

            if (!$user->email_verified_at) {
                Auth::logout();
                return response()->json([
                    'message' => 'Email belum diverifikasi. Silakan verifikasi terlebih dahulu.',
                    'requires_verification' => true,
                    'email' => $user->email
                ], 404);
            }

            $token = $user->createToken('auth-token')->plainTextToken;

            return response()->json([
                'message' => 'Login berhasil. Selamat datang kembali!',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'username' => $user->username,
                        'email' => $user->email,
                        'telp' => $user->telp,
                        'role' => $user->role,
                        'email_verified_at' => $user->email_verified_at,
                    ],
                    'access_token' => $token,
                    'token_type' => 'Bearer',
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Login gagal. Silakan coba lagi.'
            ], 500);
        }
    }

    public function profile(Request $request): JsonResponse
    {
        try {
            $user = $request->user();

            return response()->json([
                'success' => true,
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'username' => $user->username,
                        'email' => $user->email,
                        'telp' => $user->telp,
                        'role' => $user->role,
                        'email_verified_at' => $user->email_verified_at,
                        'created_at' => $user->created_at,
                        'updated_at' => $user->updated_at,
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengambil profil'
            ], 500);
        }
    }


    public function updateProfile(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'telp' => 'sometimes|string|max:15|unique:users,telp,' . $request->user()->id,
        ], [
            'name.string' => 'Nama harus berupa teks',
            'telp.unique' => 'Nomor telepon sudah digunakan',
        ]);

        try {
            $user = $request->user();

            $user->update($request->only(['name', 'telp']));

            return response()->json([
                'message' => 'Profil berhasil diperbarui',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'username' => $user->username,
                        'email' => $user->email,
                        'telp' => $user->telp,
                        'role' => $user->role,
                        'email_verified_at' => $user->email_verified_at,
                        'updated_at' => $user->updated_at,
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memperbarui profil'
            ], 500);
        }
    }

    public function logout(Request $request): JsonResponse
    {
        try {
            // Delete current access token
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'message' => 'Logout berhasil!'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Logout gagal'
            ], 500);
        }
    }


    public function logoutAll(Request $request): JsonResponse
    {
        try {
            $request->user()->tokens()->delete();

            return response()->json([
                'message' => 'Berhasil logout dari semua perangkat'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal logout dari semua perangkat',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }
}
