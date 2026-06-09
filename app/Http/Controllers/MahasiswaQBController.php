<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaQBController extends Controller
{
    public function index()
    {
        $data = DB::table('mahasiswas')->get();
        return view('mahasiswa.index_qb', compact('data'));
    }

    public function create()
    {
        return view('mahasiswa.create_qb');
    }

    public function store(Request $request)
    {
        DB::table('mahasiswas')->insert([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'jurusan' => $request->jurusan,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect('/mahasiswa-qb');
    }

    public function edit($id)
    {
        $mhs = DB::table('mahasiswas')->where('id', $id)->first();
        return view('mahasiswa.edit_qb', compact('mhs'));
    }

    public function update(Request $request, $id)
    {
        DB::table('mahasiswas')
            ->where('id', $id)
            ->update([
                'nama' => $request->nama,
                'nim' => $request->nim,
                'jurusan' => $request->jurusan,
                'updated_at' => now()
            ]);

        return redirect('/mahasiswa-qb');
    }

    public function destroy($id)
    {
        DB::table('mahasiswas')->where('id', $id)->delete();
        return redirect('/mahasiswa-qb');
    }
}