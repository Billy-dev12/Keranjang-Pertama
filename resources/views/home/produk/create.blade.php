@extends('home.layouts.main')

@section('title', 'Buat Produk Baru')

@section('content')
<h1>🛍️ Buat Produk Baru</h1>

<form action="{{ route('produk.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label for="nama_produk">Nama Produk:</label>
        <input type="text" id="nama_produk" name="nama_produk" value="{{ old('nama_produk') }}">
        @error('nama_produk')
            <div class="error-message">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="harga">Harga:</label>
        <input type="number" id="harga" name="harga" step="0.01" value="{{ old('harga') }}">
        @error('harga')
            <div class="error-message">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="stok">Stok:</label>
        <input type="number" id="stok" name="stok" value="{{ old('stok') }}">
        @error('stok')
            <div class="error-message">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-add">💾 Simpan Produk</button>
</form>

<a href="{{ route('produk.index') }}" class="back-link">⬅ Kembali ke Daftar Produk</a>
@endsection
