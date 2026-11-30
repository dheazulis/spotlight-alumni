<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AgendaController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $agendas = Agenda::latest()->paginate(10);

        return view('admin.agenda.index', compact('agendas'));
    }

    public function create()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('admin.agenda.create');
    }

    private function validasiWaktuAgenda(Request $request): void
    {
        $validator = Validator::make($request->all(), [
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'waktu_mulai' => 'required|date_format:H:i',
            'waktu_selesai' => 'nullable|date_format:H:i',
        ]);

        $validator->after(function ($validator) use ($request) {
            $tanggalMulai = $request->input('tanggal_mulai');
            $tanggalSelesai = $request->input('tanggal_selesai');
            $waktuMulai = $request->input('waktu_mulai');
            $waktuSelesai = $request->input('waktu_selesai');

            if (
                $tanggalMulai === $tanggalSelesai &&
                !empty($waktuMulai) &&
                !empty($waktuSelesai) &&
                $waktuSelesai <= $waktuMulai
            ) {
                $validator->errors()->add(
                    'waktu_selesai',
                    'Waktu selesai harus lebih besar daripada waktu mulai jika tanggalnya sama.'
                );
            }
        });

        $validator->validate();
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        $this->validasiWaktuAgenda($request);
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    if (
                        $value !== null &&
                        trim($value) !== '' &&
                        !preg_match('/\p{L}/u', $value)
                    ) {
                        $fail('Lokasi harus mengandung minimal satu huruf. Angka boleh digunakan bersama huruf.');
                    }
                },
            ],
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'waktu_mulai' => 'required|date_format:H:i',
            'waktu_selesai' => 'nullable|date_format:H:i',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:5048',
            'status' => 'required|in:draft,publikasi',
            
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('agenda', 'public');
        }

        $validated['admin_id'] = auth()->id();

        Agenda::create($validated);

        return redirect()
            ->route('admin.agenda.index')
            ->with('success', 'Agenda berhasil ditambahkan.');
    }

    public function edit(Agenda $agenda)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('admin.agenda.edit', compact('agenda'));
    }

    public function update(Request $request, Agenda $agenda)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        $this->validasiWaktuAgenda($request);

        // Pertahankan data lama jika kolom tidak diisi saat edit.
        $kolomAgenda = [
            'judul',
            'deskripsi',
            'lokasi',
            'tanggal_mulai',
            'tanggal_selesai',
            'waktu_mulai',
            'waktu_selesai',
            'status',
        ];

        foreach ($kolomAgenda as $kolom) {
            $nilaiBaru = $request->input($kolom);

            if ($nilaiBaru === null || trim((string) $nilaiBaru) === '') {
                $request->merge([
                    $kolom => $agenda->{$kolom},
                ]);
            }
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    if (
                        $value !== null &&
                        trim($value) !== '' &&
                        !preg_match('/\p{L}/u', $value)
                    ) {
                        $fail('Lokasi harus mengandung minimal satu huruf. Angka boleh digunakan bersama huruf.');
                    }
                },
            ],
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'waktu_mulai' => 'required|date_format:H:i',
            'waktu_selesai' => 'nullable|date_format:H:i',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5048',
            'status' => 'required|in:draft,publikasi',
        ]);

        if ($request->hasFile('gambar')) {
            if ($agenda->gambar) {
                Storage::disk('public')->delete($agenda->gambar);
            }

            $validated['gambar'] = $request->file('gambar')->store('agenda', 'public');
        }

        $agenda->update($validated);

        return redirect()
            ->route('admin.agenda.index')
            ->with('success', 'Agenda berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        if ($agenda->gambar) {
            Storage::disk('public')->delete($agenda->gambar);
        }

        $agenda->delete();

        return redirect()
            ->route('admin.agenda.index')
            ->with('success', 'Agenda berhasil dihapus.');
    }
}