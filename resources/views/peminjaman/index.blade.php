@extends('layouts.app')

@section('title', 'Data Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Data Peminjaman</h2>
    <a href="{{ url('/peminjaman/create') }}" class="btn btn-dark btn-sm">Tambah Peminjaman</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Anggota</th>
            <th>Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($peminjaman as $index => $p)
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
            <td>
                @if($p->status == 'dipinjam')
                    <form action="{{ url('/peminjaman/'.$p->id.'/kembalikan') }}" method="POST" class="d-inline">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Kembalikan buku ini?')">Kembalikan</button>
                    </form>
                @endif
                <a href="{{ url('/peminjaman/'.$p->id.'/edit') }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ url('/peminjaman/'.$p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Data peminjaman tidak ditemukan.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
