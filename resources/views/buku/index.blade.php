@extends('layouts.app')

@section('title', 'Data Buku')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Data Buku</h2>
    <a href="{{ url('/buku/create') }}" class="btn btn-dark btn-sm">Tambah Buku</a>
</div>

<form method="GET" action="{{ url('/buku') }}" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Cari judul atau kategori..." value="{{ $search }}">
        <button type="submit" class="btn btn-dark">Cari</button>
    </div>
</form>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($buku as $index => $b)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $b->tittle }}</td>
            <td>{{ $b->author }}</td>
            <td>{{ $b->kategori }}</td>
            <td>{{ $b->stok }}</td>
            <td>
                <a href="{{ url('/buku/'.$b->id.'/edit') }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ url('/buku/'.$b->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Data buku tidak ditemukan.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
