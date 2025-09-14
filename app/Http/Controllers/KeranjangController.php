<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    /**
     * Menampilkan isi keranjang belanja.
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('home.cart.index', compact('cart'));
    }

    /**
     * Menambahkan produk ke keranjang.
     */
    public function add(Produk $produk)
    {
        if (!$produk || !$produk->id) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        $cart = session()->get('cart', []);

        $cart[$produk->id] = [
            'name' => $produk->nama_produk,
            'price' => $produk->harga,
            'quantity' => isset($cart[$produk->id]) ? $cart[$produk->id]['quantity'] + 1 : 1
        ];

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    /**
     * Menghapus produk dari keranjang berdasarkan ID.
     */
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang!');
    }

    /**
     * Checkout -> simpan transaksi utama + detail transaksi.
     */
    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->back()->with('error', 'Keranjang masih kosong!');
        }

        // Hitung total harga
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Simpan transaksi utama
        $transaksi = Transaksi::create([
            'total_harga' => $total
        ]);

        // Simpan detail transaksi
        foreach ($cart as $item) {
            DetailTransaksi::create([
                'transaksi_id' => $transaksi->id,
                'nama_produk' => $item['name'],
                'jumlah' => $item['quantity'],
                'harga' => $item['price'],
                'subtotal' => $item['price'] * $item['quantity'],
            ]);
        }

        // kosongkan keranjang
        session()->forget('cart');

        return redirect()->route('produk.index')->with('success', 'Checkout berhasil! Transaksi tersimpan.');
    }

    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            if ($request->action === 'increase') {
                $cart[$id]['quantity']++;
            } elseif ($request->action === 'decrease') {
                if ($cart[$id]['quantity'] > 1) {
                    $cart[$id]['quantity']--;
                } else {
                    unset($cart[$id]); // kalau jumlah 0, hapus sekalian
                }
            }
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Keranjang diperbarui.');
    }

}
