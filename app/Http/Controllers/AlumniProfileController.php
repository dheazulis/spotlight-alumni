<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AlumniProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'alumni') {
            abort(403, 'Akses hanya untuk alumni.');
        }

        if (!$user->otp_verified_at) {
            return redirect()
                ->route('otp.form')
                ->with('status', 'Verifikasi OTP terlebih dahulu.');
        }

        return view('alumni.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'alumni') {
            abort(403, 'Akses hanya untuk alumni.');
        }

        if (!$user->otp_verified_at) {
            return redirect()
                ->route('otp.form')
                ->with('status', 'Verifikasi OTP terlebih dahulu.');
        }

        $validated = $request->validate([
            'tentang_saya' => ['required', 'string', 'max:3000'],
            'pesan_motivasi' => ['required', 'string', 'max:1000'],
            'program_studi' => ['required','in:Matematika,Sistem Informasi,Ilmu Aktuaria',],            'tahun_masuk' => ['required', 'integer', 'min:1990', 'max:' . date('Y')],
            'tahun_lulus' => [
                'required',
                'integer',
                'min:1990',
                'max:' . (date('Y') + 10),
                function ($attribute, $value, $fail) use ($request) {
                    $tahunMasuk = $request->input('tahun_masuk');

                    if (
                        $value !== null &&
                        $tahunMasuk !== null &&
                        $tahunMasuk !== '' &&
                        (int) $value !== ((int) $tahunMasuk + 3)
                    ) {
                        $fail('Tahun lulus harus tepat 3 tahun setelah tahun masuk.');
                    }
                },
            ],
            'status_setelah_lulus' => [
                'required',
                'in:Bekerja,Wirausaha,Melanjutkan Studi,Belum Bekerja',
            ],
            'foto_profil' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $user->update(
            collect($validated)->except('foto_profil')->all()
        );

        if ($request->hasFile('foto_profil')) {
            // Simpan foto baru terlebih dahulu
            $pathBaru = $request->file('foto_profil')
                ->store('foto-profil', 'public');

            if ($pathBaru) {
                // Simpan lokasi foto baru ke database
                $fotoLama = $user->foto_profil;

                $user->foto_profil = $pathBaru;
                $user->save();

                // Hapus foto lama setelah foto baru berhasil disimpan
                if ($fotoLama) {
                    Storage::disk('public')->delete($fotoLama);
                }
            }
        }

        return redirect()
            ->route('alumni.profile')
            ->with('status', 'Profil berhasil diperbarui.');
    }

    // Menampilkan halaman ganti password
    public function showChangePassword(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'alumni') {
            abort(403, 'Akses hanya untuk alumni.');
        }

        if (!$user->otp_verified_at) {
            return redirect()
                ->route('otp.form')
                ->with('status', 'Verifikasi OTP terlebih dahulu.');
        }

        return view('alumni.change-password');
    }

    // Memproses perubahan password
    public function updatePassword(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'alumni') {
            abort(403, 'Akses hanya untuk alumni.');
        }

        if (!$user->otp_verified_at) {
            return redirect()
                ->route('otp.form')
                ->with('status', 'Verifikasi OTP terlebih dahulu.');
        }

        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()
            ->route('alumni.profile')
            ->with('status', 'Password berhasil diperbarui.');
    }
}
