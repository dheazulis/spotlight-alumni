
@extends('layouts.dashboard')

@section('title', 'Detail Alumni')
@section('breadcrumb', 'Detail Alumni')

@section('content')
@php
    $isAdmin = auth()->user()->role === 'admin';

    $routeIndex = $isAdmin
        ? route('admin.alumni.index')
        : route('pengelola.alumni.index');
@endphp

<div class="da-page">

    {{-- HEADER HALAMAN --}}
    <div class="da-heading">
        <div>
            <span class="da-eyebrow">INFORMASI ALUMNI</span>
            <h1>Detail Alumni</h1>
            <p>Informasi lengkap profil dan perjalanan karier alumni.</p>
        </div>

        <a href="{{ $routeIndex }}" class="da-primary-button">
            ← Kembali
        </a>
    </div>

    <section class="da-detail-card">

        {{-- PROFIL, FOTO, DAN PESAN MOTIVASI --}}
        <div class="da-detail-profile">

            {{-- FOTO PROFIL --}}
            <div class="da-detail-photo">
                @if ($alumni->foto_profil)
                    <img
                        src="{{ asset('storage/' . $alumni->foto_profil) }}"
                        alt="Foto {{ $alumni->name }}"
                    >
                @else
                    <div class="da-detail-initial">
                        {{ strtoupper(substr($alumni->name, 0, 1)) }}
                    </div>
                @endif
            </div>

            {{-- IDENTITAS ALUMNI --}}
            <div class="da-detail-identity">
                <h2>{{ $alumni->name }}</h2>

                <p>{{ $alumni->email }}</p>

                <span class="da-status other">
                    {{ $alumni->status_setelah_lulus ?: 'Belum diisi' }}
                </span>
            </div>

            {{-- PESAN MOTIVASI --}}
            <div class="da-detail-motivation">
                <div class="da-motivation-icon">❝</div>

                <div>
                    <strong>Pesan Motivasi</strong>

                    <p>
                        {{ $alumni->pesan_motivasi ?: 'Belum ada pesan motivasi.' }}
                    </p>
                </div>
            </div>

        </div>

        {{-- INFORMASI PRIBADI DAN AKADEMIK --}}
        <div class="da-detail-section">
            <h3>Informasi Pribadi dan Akademik</h3>

            <div class="da-detail-grid">

                <div>
                    <small>NIM</small>
                    <strong>{{ $alumni->nim ?: '-' }}</strong>
                </div>

                <div>
                    <small>Program Studi</small>
                    <strong>{{ $alumni->program_studi ?: '-' }}</strong>
                </div>

                <div>
                    <small>Nomor HP</small>
                    <strong>{{ $alumni->nomor_hp ?: '-' }}</strong>
                </div>

                <div>
                    <small>Tahun Masuk</small>
                    <strong>{{ $alumni->tahun_masuk ?: '-' }}</strong>
                </div>

                <div>
                    <small>Angkatan Wisuda</small>
                    <strong>{{ $alumni->angkatan_wisuda ?: '-' }}</strong>
                </div>

                <div>
                    <small>Tahun Lulus</small>
                    <strong>{{ $alumni->tahun_lulus ?: '-' }}</strong>
                </div>

                <div>
                    <small>Status Setelah Lulus</small>
                    <strong>{{ $alumni->status_setelah_lulus ?: '-' }}</strong>
                </div>

            </div>
        </div>

        {{-- TENTANG SAYA DAN RIWAYAT KARIER --}}
        <div class="da-detail-bottom-grid">

            {{-- TENTANG SAYA --}}
            <div class="da-detail-section da-about-section">
                <h3>Tentang Saya</h3>

                <p>
                    {{ $alumni->tentang_saya ?: 'Belum ada informasi.' }}
                </p>
            </div>

            {{-- RIWAYAT KARIER --}}
            <div class="da-detail-section da-career-section">

                <div class="da-career-heading">
                    <div>
                        <h3>Riwayat Karier</h3>
                        <p>Perjalanan karier alumni</p>
                    </div>
                </div>

                @forelse ($alumni->careerJourneys->sortByDesc('tanggal_mulai') as $career)
                    <div class="dh-timeline">
                        <div class="dh-timeline-item">

                            <span class="dh-timeline-period">
                                {{ $career->tanggal_mulai?->format('Y') ?? 'Tahun tidak diisi' }}
                                —
                                @if ($career->masih_bekerja)
                                    Sekarang
                                @else
                                    {{ $career->tanggal_selesai?->format('Y') ?? 'Sekarang' }}
                                @endif
                            </span>

                            <h4>{{ $career->jabatan ?: '-' }}</h4>

                            <p class="da-career-company">
                                {{ $career->nama_perusahaan ?: '-' }}
                            </p>

                            @if ($career->bidang_karier)
                                <p>Bidang: {{ $career->bidang_karier }}</p>
                            @endif

                            @if ($career->deskripsi)
                                <p>{{ $career->deskripsi }}</p>
                            @endif

                        </div>
                    </div>
                @empty
                    <p>Belum ada riwayat karier yang ditambahkan.</p>
                @endforelse

            </div>

        </div>

    </section>
</div>
@endsection
