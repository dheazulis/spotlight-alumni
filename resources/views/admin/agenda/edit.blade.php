@extends('layouts.dashboard')

@section('title', 'Edit Agenda')
@section('breadcrumb', 'Kelola Agenda / Edit Agenda')

@push('styles')
<style>
    .agenda-form-page,
    .agenda-form-page * {
        box-sizing: border-box;
    }

    /* Membuat seluruh halaman form berada di tengah */
    .agenda-form-page {
        width: 100%;
        max-width: 900px;
        margin: 0 auto;
        color: var(--sd-ink, #23342b);
    }

    .agenda-form-heading {
        margin-bottom: 22px;
    }

    .agenda-form-heading h1 {
        margin: 0;
        color: var(--sd-green-950, #123d2d);
        font-size: 26px;
        line-height: 1.2;
        font-weight: 750;
    }

    .agenda-form-heading p {
        margin: 9px 0 0;
        color: var(--sd-muted, #758279);
        font-size: 14px;
        line-height: 1.6;
    }

    .agenda-back {
        display: inline-flex;
        align-items: center;
        margin-bottom: 16px;
        color: var(--sd-green-800, #1d6045);
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
    }

    .agenda-back:hover {
        color: var(--sd-green-950, #123d2d);
    }

    /* Card form */
    .agenda-form-card {
        width: 100%;
        max-width: none;
        margin: 0 auto;
        background: #fff;
        border: 1px solid var(--sd-line, #e3eae3);
        border-radius: 13px;
        box-shadow: var(--sd-shadow, 0 8px 24px rgba(24,59,42,.06));
        overflow: hidden;
    }

    .agenda-form-card-head {
        padding: 19px 22px;
        border-bottom: 1px solid var(--sd-line, #e3eae3);
    }

    .agenda-form-card-head h2 {
        margin: 0;
        color: var(--sd-green-950, #123d2d);
        font-size: 15px;
        font-weight: 750;
    }

    .agenda-form-card-head p {
        margin: 5px 0 0;
        color: var(--sd-muted, #758279);
        font-size: 13px;
        line-height: 1.5;
    }

    .agenda-form-body {
        padding: 22px;
    }

    .agenda-form-page .form-label {
        display: block;
        margin-bottom: 7px;
        color: #394b40;
        font-size: 13px;
        font-weight: 650;
    }

    .agenda-form-page .form-control,
    .agenda-form-page .form-select {
        width: 100%;
        min-height: 41px;
        padding: 9px 11px;
        border: 1px solid #dfe7df;
        border-radius: 8px;
        color: var(--sd-ink, #23342b);
        background: #fff;
        font: 400 13px/1.5 Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
        box-shadow: none;
    }

    .agenda-form-page textarea.form-control {
        min-height: 115px;
        resize: vertical;
    }

    .agenda-form-page .form-control:focus,
    .agenda-form-page .form-select:focus {
        border-color: #8bb69a;
        outline: 0;
        box-shadow: 0 0 0 3px rgba(40,118,83,.10);
    }

    .agenda-form-page .form-text {
        margin-top: 6px;
        color: #87938a;
        font-size: 11px;
    }

    /* Preview gambar */
    .agenda-image-preview {
        display: none;
        max-width: 100%;
        width: 380px;
        max-height: 230px;
        object-fit: contain;
        margin-top: 12px;
        padding: 5px;
        border: 1px solid var(--sd-line, #e3eae3);
        border-radius: 9px;
        background: #f8faf7;
    }

    /* Tombol */
    .agenda-form-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 8px;
    }

    .agenda-form-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 39px;
        padding: 9px 15px;
        border-radius: 8px;
        font: 650 13px Inter, ui-sans-serif, system-ui, sans-serif;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .agenda-form-save {
        color: #fff;
        background: var(--sd-green-800, #1d6045);
        border: 1px solid var(--sd-green-800, #1d6045);
    }

    .agenda-form-save:hover {
        color: #fff;
        background: var(--sd-green-900, #174b37);
    }

    .agenda-form-cancel {
        color: #59675e;
        background: #fff;
        border: 1px solid #dfe7df;
    }

    .agenda-form-cancel:hover {
        color: var(--sd-green-900, #174b37);
        background: #f7faf7;
    }

    /* Pesan error */
    .agenda-form-error {
        margin-bottom: 17px;
        padding: 12px 15px;
        border: 1px solid #f2d6d6;
        border-radius: 9px;
        background: #fff1f1;
        color: #b83232;
        font-size: 13px;
    }

    /* Tampilan HP */
    @media(max-width: 680px) {
        .agenda-form-page {
            max-width: 100%;
        }

        .agenda-form-heading h1 {
            font-size: 22px;
        }

        .agenda-form-body {
            padding: 16px;
        }

        .agenda-form-card-head {
            padding: 16px;
        }

        .agenda-form-actions {
            flex-direction: column-reverse;
        }

        .agenda-form-btn {
            width: 100%;
        }
    }
</style>

@endpush

@section('content')
<div class="agenda-form-page">

    <a href="{{ route('admin.agenda.index') }}" class="agenda-back">
        ← Kembali ke Daftar Agenda
    </a>

    <header class="agenda-form-heading">
        <p class="sd-eyebrow">Publikasi Fakultas</p>
        <h1>Edit Agenda</h1>
        <p>Perbarui informasi agenda kegiatan Fakultas Sains dan Teknologi.</p>
    </header>

    <section class="agenda-form-card">

        <div class="agenda-form-card-head">
            <h2>Edit Agenda Kegiatan</h2>
            <p>Perbarui informasi agenda kegiatan.</p>
        </div>

        <div class="agenda-form-body">

            @if ($errors->any())
                <div class="agenda-form-error">
                    <strong>Periksa kembali data yang kamu masukkan:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ route('admin.agenda.update', $agenda->id) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label" for="judul">
                        Judul Agenda
                    </label>

                    <input
                        type="text"
                        name="judul"
                        id="judul"
                        class="form-control @error('judul') is-invalid @enderror"
                        value="{{ old('judul', $agenda->judul ?? '') }}"
                        required
                    >

                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="deskripsi">
                        Deskripsi Kegiatan
                    </label>

                    <textarea
                        name="deskripsi"
                        id="deskripsi"
                        rows="5"
                        class="form-control @error('deskripsi') is-invalid @enderror"
                        required
                    >{{ old('deskripsi', $agenda->deskripsi ?? '') }}</textarea>

                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="lokasi">
                        Lokasi
                    </label>

                    <input
                        type="string"
                        "regex=/[a-zA-Z]/"
                        name="lokasi"
                        id="lokasi"
                        class="form-control @error('lokasi') is-invalid @enderror"
                        value="{{ old('lokasi', $agenda->lokasi ?? '') }}"
                    >

                    <div class="form-text">
                        Lokasi harus mengandung huruf. Angka boleh digunakan bersama huruf.
                    </div>

                    @error('lokasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="tanggal_mulai">
                            Tanggal Mulai
                        </label>

                        <input
                            type="date"
                            name="tanggal_mulai"
                            id="tanggal_mulai"
                            class="form-control @error('tanggal_mulai') is-invalid @enderror"
                            value="{{ old('tanggal_mulai', isset($agenda) ? $agenda->tanggal_mulai->format('Y-m-d') : '') }}"
                            required
                        >

                        @error('tanggal_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="tanggal_selesai">
                            Tanggal Selesai
                        </label>

                        <input
                            type="date"
                            name="tanggal_selesai"
                            id="tanggal_selesai"
                            class="form-control @error('tanggal_selesai') is-invalid @enderror"
                            value="{{ old('tanggal_selesai', isset($agenda) ? $agenda->tanggal_selesai?->format('Y-m-d') : '') }}"
                        >

                        @error('tanggal_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="waktu_mulai">
                            Waktu Mulai
                        </label>

                        <input
                            type="time"
                            name="waktu_mulai"
                            id="waktu_mulai"
                            class="form-control @error('waktu_mulai') is-invalid @enderror"
                            value="{{ old('waktu_mulai', $agenda->waktu_mulai ? \Carbon\Carbon::parse($agenda->waktu_mulai)->format('H:i') : '') }}"                        >

                        @error('waktu_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="waktu_selesai">
                            Waktu Selesai
                        </label>

                        <input
                            type="time"
                            name="waktu_selesai"
                            id="waktu_selesai"
                            class="form-control @error('waktu_selesai') is-invalid @enderror"
                            value="{{ old('waktu_selesai', $agenda->waktu_selesai ? \Carbon\Carbon::parse($agenda->waktu_selesai)->format('H:i') : '') }}"                        >

                        @error('waktu_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="mb-4">
                    <label class="form-label" for="gambar">
                        Gambar Sampul Agenda
                    </label>

                    @if (isset($agenda) && $agenda->gambar)
                        <p class="form-text">Gambar sampul saat ini:</p>

                        <img
                            id="preview"
                            src="{{ asset('storage/' . $agenda->gambar) }}"
                            alt="Gambar sampul agenda"
                            class="agenda-image-preview"
                        >
                    @else
                        <img
                            id="preview"
                            class="agenda-image-preview"
                            alt="Pratinjau gambar sampul"
                            style="display:none;"
                        >
                    @endif

                    <input
                        type="file"
                        name="gambar"
                        id="gambar"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="form-control @error('gambar') is-invalid @enderror"
                    >

                    <div class="form-text">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        Kosongkan jika tidak ingin mengganti gambar.
                    </div>

                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label" for="status">
                        Status Publikasi
                    </label>

                    <select
                        name="status"
                        id="status"
                        class="form-select @error('status') is-invalid @enderror"
                        required
                    >
                        <option
                            value="draft"
                            {{ old('status', $agenda->status ?? 'draft') === 'draft' ? 'selected' : '' }}
                        >
                            Draft
                        </option>

                        <option
                            value="publikasi"
                            {{ old('status', $agenda->status ?? '') === 'publikasi' ? 'selected' : '' }}
                        >
                            Publikasikan
                        </option>
                    </select>

                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="agenda-form-actions">

                    <a
                        href="{{ route('admin.agenda.index') }}"
                        class="agenda-form-btn agenda-form-cancel"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="agenda-form-btn agenda-form-save"
                    >
                        Simpan Perubahan
                    </button>

                </div>

            </form>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('gambar')?.addEventListener('change', function (event) {
    const file = event.target.files[0];
    const preview = document.getElementById('preview');

    if (file) {
        if (preview.dataset.objectUrl) {
            URL.revokeObjectURL(preview.dataset.objectUrl);
        }

        preview.dataset.objectUrl = URL.createObjectURL(file);
        preview.src = preview.dataset.objectUrl;
        preview.style.display = 'block';
    }
});
</script>
@endpush