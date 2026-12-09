@extends('layouts.app')

@section('title', 'Jurusan PPLG - Halaman Depan')

@section('content')

<div class="container py-4">

    {{-- Header Sambutan --}}
    <div class="mb-4">
        <h2 class="fw-bold mb-1" style="color: #1d6fa5;">
            {{ $tentang->judul ?? 'Selamat Datang Di Jurusan PPLG' }}
        </h2>
        <p class="mb-0" style="color: #2563eb; font-size: 14px;">
            {{ $tentang->deskripsi ?? 'Saya merupakan siswa jurusan PPLG di SMKN 4 Tasikmalaya yang sedang belajar membuat dan mengembangkan website.' }}
        </p>
    </div>

    {{-- Baris Atas: Profil & Fasilitas Laboratorium --}}
    <div class="row g-4 mb-4 align-items-stretch">
        {{-- Kartu Profil --}}
        <div class="col-lg-4">
            <div class="p-4 rounded-3 shadow-sm text-center h-100 d-flex flex-column justify-content-center align-items-center"
                 style="background: #ffffff; border: 1px solid #bfdbfe;">
                @if (!empty($tentang->foto ?? null))
                    <img src="{{ asset('storage/' . $tentang->foto) }}"
                         alt="{{ $tentang->nama ?? 'Profil PPLG' }}"
                         class="mb-3"
                         style="width: 120px; height: 120px; object-fit: cover; border-radius: 50%; border: 3px solid #93c5fd;">
                @else
                    <div class="mb-3 d-flex align-items-center justify-content-center fw-bold fs-2"
                         style="width: 120px; height: 120px; border-radius: 50%; background: #dbeafe; color: #1d6fa5; border: 3px solid #93c5fd;">
                        {{ strtoupper(substr($tentang->nama ?? 'P', 0, 1)) }}
                    </div>
                @endif

                <h5 class="fw-bold mb-1" style="color: #1e3a8a;">
                    {{ $tentang->nama ?? 'Shifa Putri' }}
                </h5>
                <p class="small mb-0" style="color: #2563eb;">
                    {{ $tentang->jurusan ?? 'Pengembangan Perangkat Lunak dan Gim' }}
                </p>
            </div>
        </div>

        {{-- Kartu Informasi & Fasilitas Laboratorium --}}
        <div class="col-lg-8">
            <div class="p-4 rounded-3 shadow-sm h-100"
                 style="background: #ffffff; border: 1px solid #bfdbfe;">
                <h5 class="fw-bold mb-2" style="color: #1d6fa5;">
                    Informasi & Fasilitas Laboratorium
                </h5>
                <p class="mb-4" style="color: #1e3a8a; font-size: 14px; line-height: 1.65;">
                    {{ $tentang->bio ?? 'Jurusan PPLG membekali siswa dengan keterampilan pengembangan perangkat lunak, pembuatan aplikasi, dan pengembangan gim.' }}
                </p>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 h-100" style="background: #eff6ff; border: 1px solid #bfdbfe;">
                            <div class="fw-bold mb-1" style="color: #1d6fa5;">Komputer</div>
                            <div class="small" style="color: #1e3a8a;">Praktikum pemrograman & aplikasi</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 h-100" style="background: #eff6ff; border: 1px solid #bfdbfe;">
                            <div class="fw-bold mb-1" style="color: #1d6fa5;">Akses Internet</div>
                            <div class="small" style="color: #1e3a8a;">Koneksi belajar & riset teknologi</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 h-100" style="background: #eff6ff; border: 1px solid #bfdbfe;">
                            <div class="fw-bold mb-1" style="color: #1d6fa5;">Perangkat Belajar</div>
                            <div class="small" style="color: #1e3a8a;">Modul & media pembelajaran PPLG</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Daftar Guru (Tampilan Saja) --}}
    <div class="p-4 rounded-3 shadow-sm" style="background: #ffffff; border: 1px solid #bfdbfe;">
        <h5 class="fw-bold mb-3" style="color: #1d6fa5;">Daftar Guru PPLG</h5>

        <div class="table-responsive rounded-2 overflow-hidden" style="border: 1px solid #bfdbfe;">
            <table class="table align-middle mb-0" style="background: #ffffff; color: #1e3a8a;">
                <thead style="background: #1d6fa5; color: #ffffff;">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Guru</th>
                        <th>Mata Pelajaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($gurus ?? [] as $i => $guru)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td class="fw-semibold">{{ $guru->nama_guru ?? $guru->nama ?? '-' }}</td>
                            <td>{{ $guru->nama_mapel ?? $guru->mapel ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-3">Belum ada data guru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection