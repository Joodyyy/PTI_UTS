@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h2>Dashboard</h2>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Total Judul Buku</h5>
                <p class="card-text fs-3">{{ $totalJudul }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Total Stok Buku</h5>
                <p class="card-text fs-3">{{ $totalStok }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Total Anggota</h5>
                <p class="card-text fs-3">{{ $totalAnggota }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Sedang Dipinjam</h5>
                <p class="card-text fs-3">{{ $sedangDipinjam }}</p>
            </div>
        </div>
    </div>
</div>

<h4>5 Peminjaman Terbaru</h4>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Anggota</th>
            <th>Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($peminjamanTerbaru as $index => $p)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $p->anggota->nama ?? '-' }}</td>
            <td>{{ $p->buku->tittle ?? '-' }}</td>
            <td>{{ $p->peminjaman }}</td>
            <td>
                @if($p->status == 'dipinjam')
                    <span class="badge bg-warning text-dark">Dipinjam</span>
                @else
                    <span class="badge bg-success">Dikembalikan</span>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">Belum ada data peminjaman.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
