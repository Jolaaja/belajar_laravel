<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::all();
        return view('mahasiswa.index', compact('mahasiswa'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required',
            'nama' => 'required',
            'prodi' => 'required',
            'jenis_kelamin' => 'required'
        ]);

        Mahasiswa::create($request->all());

        return redirect('/mahasiswa')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $mahasiswa->update([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'prodi' => $request->prodi,
            'jenis_kelamin' => $request->jenis_kelamin
        ]);

        return redirect('/mahasiswa')
            ->with('success', 'Data berhasil diubah');
    }

    public function destroy($id)
    {
        Mahasiswa::destroy($id);

        return redirect('/mahasiswa')
            ->with('success', 'Data berhasil dihapus');
    }
}
