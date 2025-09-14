@extends('home.layouts.main')
@section('content')
<h1>✏️ Edit Produk</h1>

<form action="{{ route('produk.update', $produk->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="nama_produk">Nama Produk:</label>
        <input type="text" id="nama_produk" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}">
        @error('nama_produk')
            <div class="error-message">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="harga">Harga:</label>
        <input type="number" id="harga" name="harga" step="0.01" value="{{ old('harga', $produk->harga) }}">
        @error('harga')
            <div class="error-message">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="stok">Stok:</label>
        <input type="number" id="stok" name="stok" value="{{ old('stok', $produk->stok) }}">
        @error('stok')
            <div class="error-message">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-edit">💾 Update Produk</button>
</form>

<a href="{{ route('produk.index') }}" class="back-link">⬅ Kembali ke Daftar Produk</a>
@endsection
