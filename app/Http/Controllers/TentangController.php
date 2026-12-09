<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TentangController extends Controller
{
    public function index()
    {
        $tentang = DB::table('tbl_tentang')->first();

        return view('pages.tentang', compact('tentang'));
    }

    public function edit()
    {
        $tentang = DB::table('tbl_tentang')->first();

        return view('pages.tentang-edit', compact('tentang'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama'      => 'required|string|max:100',
            'kelas'     => 'required|string|max:50',
            'jurusan'   => 'required|string|max:100',
            'kontak'    => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $tentang = DB::table('tbl_tentang')->first();

        $data = [
            'nama'       => $request->nama,
            'kelas'      => $request->kelas,
            'jurusan'    => $request->jurusan,
            'kontak'     => $request->kontak,
            'deskripsi'  => $request->deskripsi,
            'updated_at' => now(),
        ];

        if ($request->hasFile('foto')) {
            if ($tentang && $tentang->foto && Storage::disk('public')->exists($tentang->foto)) {
                Storage::disk('public')->delete($tentang->foto);
            }

            $data['foto'] = $request->file('foto')->store('foto-tentang', 'public');
        }

        if ($tentang) {
            DB::table('tbl_tentang')->where('id', $tentang->id)->update($data);
        } else {
            $data['created_at'] = now();
            DB::table('tbl_tentang')->insert($data);
        }

        return redirect()->route('tentang')->with('success', 'Profil Tentang Saya berhasil diperbarui!');
    }
}