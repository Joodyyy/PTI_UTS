@extends('layouts.app')

@section('title', 'Edit Anggota')

@section('content')
<h2>Edit Anggota</h2>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ url('/anggota/'.$anggota->id) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $anggota->nama) }}">
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $anggota->email) }}">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="no_tlp" class="form-label">No. Telepon</label>
                <input type="text" name="no_tlp" id="no_tlp" class="form-control @error('no_tlp') is-invalid @enderror" value="{{ old('no_tlp', $anggota->no_tlp) }}">
                @error('no_tlp')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <a href="{{ url('/anggota') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-dark">Perbarui</button>
        </form>
    </div>
</div>
@endsection
