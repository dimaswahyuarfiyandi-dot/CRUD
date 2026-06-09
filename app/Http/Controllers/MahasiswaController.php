<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    public function index()
    {
        $data = DB::select("SELECT * FROM mahasiswas");
        return view('mahasiswa.index', compact('data'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        DB::insert("INSERT INTO mahasiswas (nama, nim, jurusan, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())", [
            $request->nama,
            $request->nim,
            $request->jurusan
        ]);

        return redirect('/mahasiswa');
    }

    public function edit($id)
    {
        $data = DB::select("SELECT * FROM mahasiswas WHERE id = ?", [$id]);
        return view('mahasiswa.edit', ['mhs' => $data[0]]);
    }

    public function update(Request $request, $id)
    {
        DB::update("UPDATE mahasiswas SET nama=?, nim=?, jurusan=?, updated_at=NOW() WHERE id=?", [
            $request->nama,
            $request->nim,
            $request->jurusan,
            $id
        ]);

        return redirect('/mahasiswa');
    }

    public function destroy($id)
    {
        DB::delete("DELETE FROM mahasiswas WHERE id=?", [$id]);
        return redirect('/mahasiswa');
    }
}