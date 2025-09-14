<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produk = Produk::all();
        return view("home.produk.index",compact("produk"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("home.produk.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validasiData = $request->validate([
            "nama_produk"=> "required|min:3",
            "harga"=> "required|numeric",
            "stok"=> "required|numeric",
        ]);
        Produk::create($validasiData);
        return redirect()->route("produk.index")->with("success","Produk Berhasil ditaambah");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produk $produk)
    {
        return view("home.produk.edit",compact("produk"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produk $produk)
    {
        $validasiData = $request->validate([
            "nama_produk"=> "required|min:3",
            "harga"=> "required|numeric",
            "stok"=> "required|numeric",
        ]);
        $produk->update($validasiData);
        return redirect()->route("produk.index")->with("success","Produk Berhasil di Update");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produk $produk)
    {
        Produk::destroy($produk);
        return redirect()->route("produk.index")->with("success","Produk Berhasil di hapus");
    }
}
