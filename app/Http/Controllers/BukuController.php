<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $buku = Buku::when($search, function ($query, $search) {
            $query->where('tittle', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
        })->latest('buat')->get();

        return view('buku.index', compact('buku', 'search'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tittle'   => 'required|max:100',
            'author'   => 'required|max:100',
            'kategori' => 'required|max:100',
            'stok'     => 'required|integer|min:0',
        ]);

        Buku::create($request->only(['tittle', 'author', 'kategori', 'stok']));

        return redirect('/buku')->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tittle'   => 'required|max:100',
            'author'   => 'required|max:100',
            'kategori' => 'required|max:100',
            'stok'     => 'required|integer|min:0',
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update($request->only(['tittle', 'author', 'kategori', 'stok']));

        return redirect('/buku')->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect('/buku')->with('success', 'Data buku berhasil dihapus.');
    }
}
