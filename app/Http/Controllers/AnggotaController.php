<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggota = Anggota::latest('buat')->get();
        return view('anggota.index', compact('anggota'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'   => 'required|max:100',
            'email'  => 'required|email|max:100|unique:anggota,email',
            'no_tlp' => 'required|max:20',
        ]);

        Anggota::create($request->only(['nama', 'email', 'no_tlp']));

        return redirect('/anggota')->with('success', 'Data anggota berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $anggota = Anggota::findOrFail($id);
        return view('anggota.edit', compact('anggota'));
    }

    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        $request->validate([
            'nama'   => 'required|max:100',
            'email'  => 'required|email|max:100|unique:anggota,email,' . $anggota->id,
            'no_tlp' => 'required|max:20',
        ]);

        $anggota->update($request->only(['nama', 'email', 'no_tlp']));

        return redirect('/anggota')->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->delete();

        return redirect('/anggota')->with('success', 'Data anggota berhasil dihapus.');
    }
}
