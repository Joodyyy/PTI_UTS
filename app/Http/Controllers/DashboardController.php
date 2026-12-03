<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $totalJudul = Buku::count();
        $totalStok = Buku::sum('stok');
        $totalAnggota = Anggota::count();
        $sedangDipinjam = Peminjaman::where('status', 'dipinjam')->count();

        $peminjamanTerbaru = Peminjaman::with(['anggota', 'buku'])
            ->latest('buat')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalJudul', 'totalStok', 'totalAnggota', 'sedangDipinjam', 'peminjamanTerbaru'
        ));
    }
}
