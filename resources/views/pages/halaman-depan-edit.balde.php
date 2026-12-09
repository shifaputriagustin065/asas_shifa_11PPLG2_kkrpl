@extends('layouts.app')

@section('title', 'Edit Halaman Depan')

@section('content')

<div class="container py-4">

    <div class="mx-auto p-4 rounded-3 shadow-sm" style="max-width: 720px; background: #ffffff; border: 1px solid #bfdbfe;">

        <h2 class="fw-bold text-center mb-4" style="color: #1d6fa5;">
            EDIT HALAMAN DEPAN
        </h2>

        @if ($errors->any())
            <div class="alert alert-danger mb-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('halaman-depan.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold" style="color: #1e3a8a;">Judul Sambutan</label>
                <input type="text" name="judul" class="form-control" style="border-color: #93c5fd;"
                       value="{{ old('judul', $tentang->judul ?? 'Selamat Datang Di Jurusan PPLG') }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" style="color: #1e3a8a;">Deskripsi Singkat</label>
                <textarea name="deskripsi" rows="2" class="form-control" style="border-color: #93c5fd;">{{ old('deskripsi', $tentang->deskripsi ?? '') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" style="color: #1e3a8a;">Nama / Label Profil</label>
                <input type="text" name="nama" class="form-control" style="border-color: #93c5fd;"
                       value="{{ old('nama', $tentang->nama ?? '') }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" style="color: #1e3a8a;">Jurusan</label>
                <input type="text" name="jurusan" class="form-control" style="border-color: #93c5fd;"
                       value="{{ old('jurusan', $tentang->jurusan ?? 'Pengembangan Perangkat Lunak dan Gim') }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" style="color: #1e3a8a;">Deskripsi / Bio</label>
                <textarea name="bio" rows="3" class="form-control" style="border-color: #93c5fd;">{{ old('bio', $tentang->bio ?? '') }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold" style="color: #1e3a8a;">Foto / Gambar</label>
                <input type="file" name="foto" class="form-control" style="border-color: #93c5fd;"
                       accept=".jpg,.jpeg,.png">
                <small class="text-muted">Format JPG, JPEG, atau PNG. Maksimal 2 MB.</small>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('halaman-depan') }}" class="btn px-4 py-2"
                   style="background: #6b7280; color: #ffffff; font-weight: 600; border-radius: 6px;">
                    Kembali
                </a>
                <button type="submit" class="btn px-4 py-2"
                        style="background: #1d6fa5; color: #ffffff; font-weight: 600; border-radius: 6px;">
                    Simpan Perubahan
                </button>
            </div>
        </form>

    </div>

</div>

@endsection