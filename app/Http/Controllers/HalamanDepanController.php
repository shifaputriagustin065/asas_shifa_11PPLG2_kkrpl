<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class HalamanDepanController extends Controller
{
    public function index()
    {
        $tentang = DB::table('tbl_tentang')->first();

        $gurus = DB::table('tbl_guru')
            ->leftJoin('tbl_mapel', 'tbl_guru.id_mapel', '=', 'tbl_mapel.id_mapel')
            ->select('tbl_guru.*', 'tbl_mapel.nama_mapel')
            ->get();

        $mapels = DB::table('tbl_mapel')->get();

        return view('pages.halaman-depan', compact('tentang', 'gurus', 'mapels'));
    }
}