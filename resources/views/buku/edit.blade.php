@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
<h2>Edit Buku</h2>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ url('/buku/'.$buku->id) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="tittle" class="form-label">Judul Buku</label>
                <input type="text" name="tittle" id="tittle" class="form-control @error('tittle') is-invalid @enderror" value="{{ old('tittle', $buku->tittle) }}">
                @error('tittle')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="author" class="form-label">Penulis</label>
                <input type="text" name="author" id="author" class="form-control @error('author') is-invalid @enderror" value="{{ old('author', $buku->author) }}">
                @error('author')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <input type="text" name="kategori" id="kategori" class="form-control @error('kategori') is-invalid @enderror" value="{{ old('kategori', $buku->kategori) }}">
                @error('kategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="stok" class="form-label">Stok</label>
                <input type="number" name="stok" id="stok" class="form-control @error('stok') is-invalid @enderror" value="{{ old('stok', $buku->stok) }}" min="0">
                @error('stok')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <a href="{{ url('/buku') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-dark">Perbarui</button>
        </form>
    </div>
</div>
@endsection
