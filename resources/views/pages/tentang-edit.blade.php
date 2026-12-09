@extends('layouts.app')

@section('title', 'Edit Tentang / Profil Pembuat')

@section('content')

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: #1d6fa5;">Edit Tentang / Profil Pembuat</h2>
            <p class="text-muted small mb-0">Perbarui informasi profil pembuat yang tampil di halaman depan.</p>
        </div>
        <a href="{{ route('tentang') }}" class="btn btn-outline-primary">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <form action="{{ route('tentang.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nama" class="form-label fw-semibold">Nama Pembuat</label>
                    <input type="text"
                           id="nama"
                           name="nama"
                           class="form-control"
                           value="{{ old('nama', $tentang->nama ?? $tentang->nama_pembuat ?? 'Shifa Putri') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label for="kelas" class="form-label fw-semibold">Kelas</label>
                    <input type="text"
                           id="kelas"
                           name="kelas"
                           class="form-control"
                           value="{{ old('kelas', $tentang->kelas ?? 'XI PPLG 2') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label for="jurusan" class="form-label fw-semibold">Jurusan</label>
                    <input type="text"
                           id="jurusan"
                           name="jurusan"
                           class="form-control"
                           value="{{ old('jurusan', $tentang->jurusan ?? 'Pengembangan Perangkat Lunak dan Gim (PPLG)') }}">
                </div>

                <div class="mb-3">
                    <label for="kontak" class="form-label fw-semibold">Kontak / Email</label>
                    <input type="text"
                           id="kontak"
                           name="kontak"
                           class="form-control"
                           value="{{ old('kontak', $tentang->kontak ?? 'Shifaputriagustin2@gmail.com') }}">
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi Singkat</label>
                    <textarea id="deskripsi"
                              name="deskripsi"
                              rows="4"
                              class="form-control">{{ old('deskripsi', $tentang->deskripsi ?? 'Saya merupakan siswa jurusan PPLG yang sedang belajar membuat dan mengembangkan website.') }}</textarea>
                </div>

                <div class="mb-4">
                    <label for="foto" class="form-label fw-semibold">Foto Profil (Opsional)</label>
                    <input type="file"
                           id="foto"
                           name="foto"
                           class="form-control"
                           accept="image/*">
                    @if (!empty($tentang->foto_pembuat ?? null))
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $tentang->foto_pembuat) }}"
                                 alt="Foto saat ini"
                                 class="rounded-2 border"
                                 style="height: 90px; object-fit: cover;">
                        </div>
                    @endif
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('tentang') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn text-white fw-semibold" style="background-color: #1d6fa5;">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection