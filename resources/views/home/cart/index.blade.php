@extends('home.layouts.main')

@section('content')
<h1>🛒 Keranjang Belanja</h1>

@if(session('success'))
    <div class="success-message">
        {{ session('success') }}
    </div>
@endif

@if(count($cart) > 0)
    @php $totalPrice = 0; @endphp

    @foreach($cart as $id => $details)
        <div class="cart-item">
            <div>
                <h3>{{ $details['name'] }}</h3>
                <p>Harga: Rp. {{ number_format($details['price'],0,',','.') }}</p>
                <p>Jumlah: {{ $details['quantity'] }}</p>
            </div>
            <div class="item-actions">
                {{-- Tombol Kurang --}}
                <form action="{{ route('cart.update', $id) }}" method="POST" style="display:inline;">
                    @csrf
                    <input type="hidden" name="action" value="decrease">
                    <button type="submit" class="btn btn-update">-</button>
                </form>

                {{-- Tombol Tambah --}}
                <form action="{{ route('cart.update', $id) }}" method="POST" style="display:inline;">
                    @csrf
                    <input type="hidden" name="action" value="increase">
                    <button type="submit" class="btn btn-update">+</button>
                </form>

                {{-- Tombol Hapus --}}
                <form action="{{ route('cart.remove', $id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-remove">Hapus</button>
                </form>
            </div>
        </div>

        @php $totalPrice += $details['price'] * $details['quantity']; @endphp
    @endforeach

    <div class="total-price">
        Total Harga: Rp. {{ number_format($totalPrice,0,',','.') }}
    </div>

    <form action="{{ route('checkout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-checkout">Selesaikan Pembelian</button>
    </form>
@else
    <p class="empty-cart-message">Keranjang Anda kosong.</p>
@endif

<a href="{{ route('produk.index') }}" class="back-link">Lanjutkan Belanja</a>
@endsection
