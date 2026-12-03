<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['anggota', 'buku'])->latest('buat')->get();
        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $anggota = Anggota::all();
        $buku = Buku::where('stok', '>', 0)->get();
        return view('peminjaman.create', compact('anggota', 'buku'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'member_id'   => 'required|exists:anggota,id',
            'book_id'     => 'required|exists:buku,id',
            'peminjaman'  => 'required|date',
        ]);

        $buku = Buku::findOrFail($request->book_id);

        if ($buku->stok <= 0) {
            return back()->withErrors(['book_id' => 'Stok buku habis, tidak bisa dipinjam.'])->withInput();
        }

        Peminjaman::create([
            'member_id'   => $request->member_id,
            'book_id'     => $request->book_id,
            'peminjaman'  => $request->peminjaman,
            'status'      => 'dipinjam',
        ]);

        $buku->decrement('stok');

        return redirect('/peminjaman')->with('success', 'Data peminjaman berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $anggota = Anggota::all();
        $buku = Buku::all();
        return view('peminjaman.edit', compact('peminjaman', 'anggota', 'buku'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'member_id'   => 'required|exists:anggota,id',
            'book_id'     => 'required|exists:buku,id',
            'peminjaman'  => 'required|date',
        ]);

        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update($request->only(['member_id', 'book_id', 'peminjaman']));

        return redirect('/peminjaman')->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status == 'dipinjam') {
            $peminjaman->update(['status' => 'dikembalikan']);
            $peminjaman->buku->increment('stok');
            return redirect('/peminjaman')->with('success', 'Buku berhasil dikembalikan.');
        }

        return redirect('/peminjaman')->with('success', 'Buku sudah dikembalikan sebelumnya.');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();

        return redirect('/peminjaman')->with('success', 'Data peminjaman berhasil dihapus.');
    }
}
