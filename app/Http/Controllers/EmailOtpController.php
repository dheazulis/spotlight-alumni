<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class EmailOtpController extends Controller
{

    public function send(Request $request)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'alumni') {
            abort(403);
        }

        if ($request->session()->get('otp_verified_this_session', false)) {
            return redirect('/dashboard');
        }

        $key = 'otp-send:' . $user->id;

        if (RateLimiter::tooManyAttempts($key, 3)) {
            return back()->withErrors([
                'otp' => 'Terlalu banyak permintaan OTP. Coba lagi beberapa menit lagi.',
            ]);
        }

        RateLimiter::hit($key, 300);

        $otp = (string) random_int(100000, 999999);

        try {
            DB::transaction(function () use ($user, $otp) {

                // Kunci baris pengguna agar pengiriman OTP
                // untuk akun yang sama tidak berjalan bersamaan.
                DB::table('users')
                    ->where('id', $user->id)
                    ->lockForUpdate()
                    ->first();

                // Hapus seluruh OTP sebelumnya.
                DB::table('email_otps')
                    ->where('user_id', $user->id)
                    ->delete();

                // Simpan OTP terbaru.
                DB::table('email_otps')->insert([
                    'user_id' => $user->id,
                    'otp_hash' => Hash::make($otp),
                    'expires_at' => now()->addMinutes(5),
                    'attempts' => 0,
                    'verified_at' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Kirim email sebelum transaksi selesai.
                Mail::raw(
                    "Kode OTP Spotlight Alumni FST kamu adalah: {$otp}\n\n"
                    . "Kode berlaku selama 5 menit. Jangan bagikan kode ini kepada siapa pun.",
                    function ($message) use ($user) {
                        $message->to($user->email)
                            ->subject('Kode Verifikasi Spotlight Alumni FST');
                    }
                );
            });

        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors([
                'otp' => 'Email OTP gagal dikirim. Periksa konfigurasi email.',
            ]);
        }

        return redirect('/verify-otp')
            ->with('status', 'OTP sudah dikirim ke email terdaftar.');
    }

    public function showVerify(Request $request)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'alumni') {
            abort(403);
        }

        if ($request->session()->get('otp_verified_this_session', false)) {
            return redirect('/dashboard');
        }

        return view('auth.verify-otp');
    }


    public function verify(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $user = $request->user();

        if (!$user || $user->role !== 'alumni') {
            abort(403);
        }

        if ($request->session()->get('otp_verified_this_session', false)) {
            return redirect('/dashboard');
        }

        $result = DB::transaction(function () use ($user, $request) {

            // Kunci akun pengguna agar proses verifikasi
            // dan pengiriman OTP tidak saling bertabrakan.
            DB::table('users')
                ->where('id', $user->id)
                ->lockForUpdate()
                ->first();

            // Ambil dan kunci OTP milik pengguna.
            $record = DB::table('email_otps')
                ->where('user_id', $user->id)
                ->whereNull('verified_at')
                ->lockForUpdate()
                ->first();

            if (!$record) {
                return ['status' => 'unavailable'];
            }

            // Periksa masa berlaku OTP.
            if (now()->greaterThanOrEqualTo($record->expires_at)) {
                DB::table('email_otps')
                    ->where('id', $record->id)
                    ->delete();

                return ['status' => 'expired'];
            }

            // Periksa batas percobaan.
            if ($record->attempts >= 5) {
                DB::table('email_otps')
                    ->where('id', $record->id)
                    ->delete();

                return [
                    'status' => 'limit',
                    'id' => $record->id,
                ];
            }

            // Periksa kode OTP.
            if (!Hash::check($request->otp, $record->otp_hash)) {

                $attempts = $record->attempts + 1;

                if ($attempts >= 5) {
                    DB::table('email_otps')
                        ->where('id', $record->id)
                        ->delete();

                    return [
                        'status' => 'limit',
                        'id' => $record->id,
                    ];
                }

                DB::table('email_otps')
                    ->where('id', $record->id)
                    ->update([
                        'attempts' => $attempts,
                        'updated_at' => now(),
                    ]);

                return [
                    'status' => 'wrong',
                    'remaining' => 5 - $attempts,
                ];
            }

            // Tandai OTP sebagai sudah digunakan.
            DB::table('email_otps')
                ->where('id', $record->id)
                ->update([
                    'verified_at' => now(),
                    'updated_at' => now(),
                ]);

            // Simpan waktu verifikasi terakhir.
            DB::table('users')
                ->where('id', $user->id)
                ->update([
                    'otp_verified_at' => now(),
                ]);

            return ['status' => 'success'];
        });

        // Proses hasil setelah transaksi selesai.
        if ($result['status'] === 'limit') {
            return $this->logoutAfterOtpAttemptsExceeded(
                $request,
                $result['id']
            );
        }

        if ($result['status'] === 'expired') {
            return back()->withErrors([
                'otp' => 'OTP sudah kedaluwarsa. Silakan minta OTP baru.',
            ]);
        }

        if ($result['status'] === 'unavailable') {
            return back()->withErrors([
                'otp' => 'OTP tidak tersedia. Silakan minta OTP baru.',
            ]);
        }

        if ($result['status'] === 'wrong') {
            return back()->withErrors([
                'otp' => 'Kode OTP salah. Sisa percobaan: '
                    . $result['remaining'] . ' kali.',
            ]);
        }

        // Izinkan akses selama sesi login saat ini saja.
        $request->session()->put('otp_verified_this_session', true);

        return redirect('/dashboard')
            ->with('status', 'Email berhasil diverifikasi.');
    }

    /**
     * Logout otomatis ketika pengguna salah memasukkan OTP 5 kali.
     */
    private function logoutAfterOtpAttemptsExceeded(
        Request $request,
        int $otpId
    ) {
        // Hapus OTP yang sudah mencapai batas percobaan.
        DB::table('email_otps')
            ->where('id', $otpId)
            ->delete();

        // Logout pengguna.
        Auth::logout();

        // Hapus sesi login lama.
        $request->session()->invalidate();

        // Buat token CSRF baru.
        $request->session()->regenerateToken();

        // Arahkan kembali ke halaman login.
        return redirect()
            ->route('login')
            ->withErrors([
                'username' => 'Kamu telah salah memasukkan kode OTP sebanyak 5 kali. Silakan login kembali.',
            ]);
    }
}
