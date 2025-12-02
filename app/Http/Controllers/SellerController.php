<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Pesanan;

class SellerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produk = Produk::all(); // ambil semua data produk
        return view('seller.index', compact('produk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('seller.produk.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => 'required|in:aktif,nonaktif',
            'deskripsi' => 'required',
        ]);

        if ($request->hasFile('gambar')) {
    $image = $request->file('gambar');
    $filename = time() . '_' . $image->getClientOriginalName();
    $image->move(public_path('gambar'), $filename);
    $validatedData['gambar'] = $filename;
}

        Produk::create([
            'nama' => $request->nama, // disesuaikan sama kolom di model
            'harga' => $request->harga,
            'stok' => $request->stok,
            'gambar' => $validatedData['gambar'],
            'status' => $request->status,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect('seller');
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
