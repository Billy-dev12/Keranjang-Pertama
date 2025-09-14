<?php

use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/debug-session', function () {
    return response()->json(session()->get('cart', []));
});

Route::get('/clean-cart', function () {
    $cart = session()->get('cart', []);
    unset($cart[""]);
    session()->put('cart', $cart);
    return redirect()->route('cart.index')->with('success', 'Cart dibersihkan dari item kosong.');
});

Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
Route::get('/transaksi/{id}', [TransaksiController::class, 'show'])->name('transaksi.show');
Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');


Route::resource("produk",ProdukController::class);
Route::get('cart', [KeranjangController::class, 'index'])->name('cart.index');
Route::post('cart/add/{produk}', [KeranjangController::class, 'add'])->name('cart.add'); // Ubah {product} menjadi {produk}
Route::delete('/cart/remove/{id}', [KeranjangController::class, 'remove'])->name('cart.remove');
Route::post('checkout', [KeranjangController::class, 'checkout'])->name('checkout');
Route::post('/cart/update/{id}', [KeranjangController::class, 'update'])->name('cart.update');
