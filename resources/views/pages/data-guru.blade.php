@extends('layouts.app')

@section('title', 'Data Guru')

@section('content')

<div class="container py-4">

    <div class="text-center mb-4">
        <h2 class="fw-bold mb-1" style="color:#1d6fa5;">
            DATA GURU
        </h2>
        <p class="mb-0" style="font-size:14px; color:#2563eb;">
            Informasi data guru dan mata pelajaran
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success mb-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('guru.create') }}"
           class="btn btn-sm px-3 py-2"
           style="background:#1d6fa5; color:#ffffff; font-weight:600; border-radius:6px;">
            + Tambah Guru
        </a>
    </div>

    <div class="table-responsive rounded-3 shadow-sm" style="border:1px solid #bfdbfe;">
        <table class="table align-middle mb-0" style="background:#ffffff; color:#1e3a8a;">
            <thead style="background:#1d6fa5; color:#ffffff;">
                <tr>
                    <th style="width:55px;">No</th>
                    <th style="width:85px;">Foto</th>
                    <th>NIP</th>
                    <th>Nama Guru</th>
                    <th>Mata Pelajaran</th>
                    <th>No. HP</th>
                    <th style="width:120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($gurus ?? [] as $index => $guru)
                    @php
                        $guruId = $guru->id_guru ?? $guru->id ?? null;
                        $namaGuru = $guru->nama_guru ?? $guru->nama ?? 'Guru';
                        $namaMapel = $guru->nama_mapel ?? $guru->mapel ?? '-';
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            @if (!empty($guru->foto))
                                <img src="{{ asset('storage/' . $guru->foto) }}"
                                     alt="{{ $namaGuru }}"
                                     style="width:42px; height:42px; object-fit:cover; border-radius:50%; border:2px solid #93c5fd;">
                            @else
                                <div style="width:42px; height:42px; background:#dbeafe; color:#1d6fa5; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700;">
                                    {{ strtoupper(substr($namaGuru, 0, 1)) }}
                                </div>
                            @endif
                        </td>
                        <td>{{ $guru->nip ?? '-' }}</td>
                        <td class="fw-semibold">{{ $namaGuru }}</td>
                        <td>{{ $namaMapel }}</td>
                        <td>{{ $guru->no_hp ?? '-' }}</td>
                        <td>
                            @if (!is_null($guruId))
                                <a href="{{ route('guru.edit', $guruId) }}"
                                   class="btn btn-sm"
                                   style="background:#3b82f6; color:#ffffff; font-weight:600; padding:3px 8px; border-radius:5px;">
                                    Edit
                                </a>
                                <form action="{{ route('guru.destroy', $guruId) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm"
                                            style="background:#1e40af; color:#ffffff; font-weight:600; padding:3px 8px; border-radius:5px;"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        Hapus
                                    </button>
                                </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4" style="color:#1e3a8a;">
                            Belum ada data guru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection