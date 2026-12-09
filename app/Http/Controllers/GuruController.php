<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = DB::table('tbl_guru')
            ->leftJoin('tbl_mapel', 'tbl_guru.id_mapel', '=', 'tbl_mapel.id_mapel')
            ->select('tbl_guru.*', 'tbl_mapel.nama_mapel')
            ->get();

        return view('pages.data-guru', compact('gurus'));
    }

    public function create()
    {
        $mapels = DB::table('tbl_mapel')->get();

        return view('pages.guru_create', compact('mapels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip'       => 'required|string|max:50',
            'nama_guru' => 'required|string|max:150',
            'id_mapel'  => 'required',
            'no_hp'     => 'required|string|max:30',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('guru', 'public');
        }

        DB::table('tbl_guru')->insert([
            'nip'       => $validated['nip'],
            'nama_guru' => $validated['nama_guru'],
            'id_mapel'  => $validated['id_mapel'],
            'no_hp'     => $validated['no_hp'],
            'foto'      => $fotoPath,
        ]);

        return redirect()->route('data-guru')->with('success', 'Data guru berhasil disimpan.');
    }

    public function edit($id)
    {
        $guru = DB::table('tbl_guru')->where('id_guru', $id)->first();
        $mapels = DB::table('tbl_mapel')->get();

        return view('pages.guru_edit', compact('guru', 'mapels'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nip'       => 'required|string|max:50',
            'nama_guru' => 'required|string|max:150',
            'id_mapel'  => 'required',
            'no_hp'     => 'required|string|max:30',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'nip'       => $validated['nip'],
            'nama_guru' => $validated['nama_guru'],
            'id_mapel'  => $validated['id_mapel'],
            'no_hp'     => $validated['no_hp'],
        ];

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('guru', 'public');
        }

        DB::table('tbl_guru')->where('id_guru', $id)->update($data);

        return redirect()->route('data-guru')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy($id)
    {
        DB::table('tbl_guru')->where('id_guru', $id)->delete();

        return redirect()->route('data-guru')->with('success', 'Data guru berhasil dihapus.');
    }
}