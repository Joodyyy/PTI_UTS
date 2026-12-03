@extends('layouts.app')

@section('title', 'Edit Peminjaman')

@section('content')
<h2>Edit Peminjaman</h2>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ url('/peminjaman/'.$peminjaman->id) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="member_id" class="form-label">Anggota</label>
                <select name="member_id" id="member_id" class="form-select @error('member_id') is-invalid @enderror">
                    <option value="">-- Pilih Anggota --</option>
                    @foreach($anggota as $a)
                        <option value="{{ $a->id }}" {{ old('member_id', $peminjaman->member_id) == $a->id ? 'selected' : '' }}>{{ $a->nama }}</option>
                    @endforeach
                </select>
                @error('member_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="book_id" class="form-label">Buku</label>
                <select name="book_id" id="book_id" class="form-select @error('book_id') is-invalid @enderror">
                    <option value="">-- Pilih Buku --</option>
                    @foreach($buku as $b)
                        <option value="{{ $b->id }}" {{ old('book_id', $peminjaman->book_id) == $b->id ? 'selected' : '' }}>{{ $b->tittle }} (Stok: {{ $b->stok }})</option>
                    @endforeach
                </select>
                @error('book_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="peminjaman" class="form-label">Tanggal Peminjaman</label>
                <input type="date" name="peminjaman" id="peminjaman" class="form-control @error('peminjaman') is-invalid @enderror" value="{{ old('peminjaman', $peminjaman->peminjaman) }}">
                @error('peminjaman')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <a href="{{ url('/peminjaman') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-dark">Perbarui</button>
        </form>
    </div>
</div>
@endsection
