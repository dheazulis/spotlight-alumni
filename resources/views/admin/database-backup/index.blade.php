
@extends('layouts.dashboard')

@section('title', 'Backup Database')
@section('breadcrumb', 'Backup Database')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    #backup-database-page {
        --backup-green: #198754;
        --backup-green-hover: #157347;
        --backup-text: #263449;
        --backup-muted: #7b8493;
        --backup-border: #e7ebf0;

        color: var(--backup-text);
    }

    #backup-database-page .backup-banner {
        background: #1d6045;
        color: #fff;
        padding: 22px 30px;
    }

    #backup-database-page .backup-banner h1 {
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    #backup-database-page .backup-banner p {
        margin-bottom: 0;
    }

    #backup-database-page .backup-content {
        max-width: 1100px;
        margin: 28px auto;
        padding: 0 20px 30px;
    }

    #backup-database-page .backup-heading {
        margin-bottom: 22px;
    }

    #backup-database-page .backup-heading h2 {
        font-size: 32px;
        font-weight: 600;
        margin-bottom: 5px;
        color: var(--backup-text);
    }

    #backup-database-page .backup-heading p {
        color: var(--backup-muted);
        margin-bottom: 0;
    }

    #backup-database-page .card {
        background: #fff;
        border: 1px solid var(--backup-border);
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(30, 55, 40, .05);
    }

    #backup-database-page .card-body {
        padding: 24px;
    }

    #backup-database-page .section-title {
        color: var(--backup-text);
        font-size: 20px;
        font-weight: 600;
    }

    #backup-database-page .text-muted {
        color: var(--backup-muted) !important;
    }

    #backup-database-page .btn-primary,
    #backup-database-page .btn-success {
        background: var(--backup-green);
        border: 1px solid var(--backup-green);
        color: #fff;
        border-radius: 7px;
        padding: 8px 14px;
    }

    #backup-database-page .btn-primary:hover,
    #backup-database-page .btn-success:hover {
        background: var(--backup-green-hover);
        border-color: var(--backup-green-hover);
        color: #fff;
    }

    #backup-database-page .btn-danger {
        background: #fff0f0;
        color: #d14343;
        border: 1px solid #f5d5d5;
        border-radius: 7px;
        padding: 8px 14px;
    }

    #backup-database-page .btn-danger:hover {
        background: #ffe1e1;
        color: #bd3030;
    }

    #backup-database-page .btn-secondary {
        background: #fff;
        color: #596579;
        border: 1px solid #dfe4ea;
        border-radius: 7px;
    }

    #backup-database-page .table-responsive {
        border-radius: 8px;
    }

    #backup-database-page .table {
        margin-bottom: 0;
        vertical-align: middle;
        color: var(--backup-text);
    }

    #backup-database-page .table thead th {
        background: #f5f8f6;
        color: #39465a;
        font-weight: 700;
        white-space: nowrap;
        padding: 12px;
    }

    #backup-database-page .table td {
        padding: 10px 12px;
        border-color: var(--backup-border);
    }

    #backup-database-page .table tbody tr:hover {
        background: #f5faf6;
    }

    #backup-database-page .alert {
        border-radius: 8px;
    }

    #backup-database-page .alert-success {
        background: #eaf7ef;
        border: 1px solid #d5ecdd;
        color: #187344;
    }

    #backup-database-page .alert-danger {
        background: #fff0f0;
        border: 1px solid #f5d5d5;
        color: #bd3030;
    }

    #backup-database-page .backup-empty {
        padding: 40px 15px;
        text-align: center;
    }

    #backup-database-page .backup-empty h5 {
        color: var(--backup-text);
        font-weight: 600;
    }

    .back {
        display: inline-block;
        margin-top: 15px;
        color: #1d6045 !important;
        text-decoration: none;
    }

    @media (max-width: 768px) {
        #backup-database-page .backup-banner {
            padding: 18px 20px;
        }

        #backup-database-page .backup-content {
            padding: 0 14px 24px;
            margin-top: 20px;
        }

        #backup-database-page .backup-heading h2 {
            font-size: 25px;
        }

        #backup-database-page .card-body {
            padding: 18px;
        }

        #backup-database-page .table {
            min-width: 650px;
        }

    }
</style>
@endpush

@section('content')

<div id="backup-database-page">

    {{-- HEADER HALAMAN --}}
    <header class="backup-banner">
        <h1>Backup Database</h1>
        <p>Spotlight Alumni Fakultas Sains dan Teknologi</p>
    </header>

    <main class="backup-content">

        {{-- JUDUL HALAMAN --}}
        <div class="backup-heading">
            <h2>Kelola Backup Database</h2>
            <p>
                Buat dan unduh salinan database untuk menjaga keamanan data sistem.
            </p>
        </div>

        {{-- NOTIFIKASI BERHASIL --}}
        @if (session('status'))
            <div class="alert alert-success mb-4">
                {{ session('status') }}
            </div>
        @endif

        {{-- NOTIFIKASI ERROR --}}
        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <strong>Terjadi kesalahan:</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- MEMBUAT BACKUP --}}
        <div class="card mb-4">
            <div class="card-body">

                <h5 class="section-title mb-2">
                    Buat Backup Database
                </h5>

                <p class="text-muted mb-3">
                    Sistem akan membuat salinan database dalam format ZIP.
                </p>

                <form
                    action="{{ route('database-backup.backup') }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin membuat backup database sekarang?')"
                >
                    @csrf

                    <button type="submit" class="btn btn-primary">
                        Buat Backup Sekarang
                    </button>
                </form>

            </div>
        </div>

        {{-- DAFTAR BACKUP --}}
        <div class="card mb-4">
            <div class="card-body">

                <h5 class="section-title mb-2">
                    Daftar File Backup
                </h5>

                <p class="text-muted mb-3">
                    Daftar seluruh file backup ZIP yang tersimpan di sistem.
                </p>

                @if ($backups->count() > 0)

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">

                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama File</th>
                                    <th>Ukuran</th>
                                    <th>Tanggal Backup</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($backups as $index => $backup)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td>
                                            {{ $backup['name'] }}
                                        </td>

                                        <td>
                                            {{ number_format($backup['size'] / 1024, 2) }} KB
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::createFromTimestamp($backup['date'])->format('d-m-Y H:i:s') }}
                                        </td>

                                        <td>
                                            <a
                                                href="{{ route('database-backup.download', $backup['name']) }}"
                                                class="btn btn-success btn-sm"
                                            >
                                                Download ZIP
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                @else

                    <div class="backup-empty">
                        <h5>Belum Ada File Backup</h5>

                        <p class="text-muted mb-0">
                            Silakan buat backup database terlebih dahulu.
                        </p>
                    </div>

                @endif

            </div>
        </div>

        {{-- MENU RESTORE KHUSUS ADMIN --}}
        @if (auth()->user()->role === 'admin')

            <div class="card mb-4">
                <div class="card-body">

                    <h5 class="section-title mb-2 text-danger">
                        Restore Database
                    </h5>

                    <p class="text-muted mb-3">
                        Pulihkan database menggunakan salah satu file backup ZIP
                        yang telah tersimpan.
                    </p>

                    <a
                        href="{{ route('admin.database-restore.index') }}"
                        class="btn btn-danger"
                    >
                        Buka Halaman Restore
                    </a>

                </div>
            </div>

        @endif

        {{-- KEMBALI KE DASHBOARD --}}
        <a href="{{ route('dashboard') }}" class="back">
            ← Kembali ke Dashboard
        </a>

    </main>

</div>

@endsection
