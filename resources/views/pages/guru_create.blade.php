@extends('layouts.app')

@section('title', 'Tambah Guru')

@section('content')

<div class="container py-4">

    <div class="mx-auto p-4 rounded-3 shadow-sm" style="max-width: 720px; background: #ffffff; border: 1px solid #bfdbfe;">

        <h2 class="fw-bold text-center mb-4" style="color: #1d6fa5;">
            TAMBAH DATA GURU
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

        <form action="{{ route('guru.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold" style="color: #1e3a8a;">NIP</label>
                <input type="text" name="nip" class="form-control" style="border-color: #93c5fd;"
                       value="{{ old('nip') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" style="color: #1e3a8a;">Nama Guru</label>
                <input type="text" name="nama_guru" class="form-control" style="border-color: #93c5fd;"
                       value="{{ old('nama_guru') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" style="color: #1e3a8a;">Mata Pelajaran</label>
                <select name="id_mapel" class="form-select" style="border-color: #93c5fd;" required>
                    <option value="">-- Pilih Mata Pelajaran --</option>
                    @foreach ($mapels ?? [] as $mapel)
                        @php
                            $mapelValue = $mapel->id_mapel ?? $mapel->id;
                            $mapelLabel = $mapel->nama_mapel ?? $mapel->nama ?? 'Mata Pelajaran';
                        @endphp
                        <option value="{{ $mapelValue }}" {{ old('id_mapel') == $mapelValue ? 'selected' : '' }}>
                            {{ $mapelLabel }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" style="color: #1e3a8a;">Nomor HP</label>
                <input type="text" name="no_hp" class="form-control" style="border-color: #93c5fd;"
                       value="{{ old('no_hp') }}" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold" style="color: #1e3a8a;">Foto Guru</label>
                <input type="file" name="foto" class="form-control" style="border-color: #93c5fd;"
                       accept=".jpg,.jpeg,.png">
                <small class="text-muted">Format JPG, JPEG, atau PNG. Maksimal 2 MB.</small>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('data-guru') }}" class="btn px-4 py-2"
                   style="background: #6b7280; color: #ffffff; font-weight: 600; border-radius: 6px;">
                    Kembali
                </a>
                <button type="submit" class="btn px-4 py-2"
                        style="background: #1d6fa5; color: #ffffff; font-weight: 600; border-radius: 6px;">
                    Simpan Guru
                </button>
            </div>
        </form>

    </div>

</div>

@endsection