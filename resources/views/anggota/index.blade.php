@extends('layouts.app')

@section('title', 'Data Anggota')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Data Anggota</h2>
    <a href="{{ url('/anggota/create') }}" class="btn btn-dark btn-sm">Tambah Anggota</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>No. Telepon</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($anggota as $index => $a)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $a->nama }}</td>
            <td>{{ $a->email }}</td>
            <td>{{ $a->no_tlp }}</td>
            <td>
                <a href="{{ url('/anggota/'.$a->id.'/edit') }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ url('/anggota/'.$a->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">Data anggota tidak ditemukan.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
