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
        $produk = Produk::all(); // ambil semua data produk dari database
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
            'nama' => 'required|string',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => 'required|in:aktif,nonaktif',
            'deskripsi' => 'nullable|string',
        ]);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('produk-images', 'public');
            $validatedData['gambar'] = $path;
    }


        Produk::create($validatedData);

        return redirect()->route('produk.index');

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
    public function edit($id)
{
    $produk = Produk::findOrFail($id);
    return view('seller.produk.edit', compact('produk'));
}

public function update(Request $request, Produk $produk)
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'harga' => 'required|numeric',
        'stok' => 'required|integer',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'status' => 'required|in:aktif,nonaktif',
        'deskripsi' => 'nullable|string',
    ]);

    // update data basic
    $produk->nama = $request->nama;
    $produk->harga = $request->harga;
    $produk->stok = $request->stok;
    $produk->status = $request->status;
    $produk->deskripsi = $request->deskripsi;

    // kalau upload gambar baru
    if ($request->hasFile('gambar')) {
        // hapus gambar lama (kalau ada)
        if ($produk->gambar && file_exists(storage_path('app/public/' . $produk->gambar))) {
            unlink(storage_path('app/public/' . $produk->gambar));
        }

        // upload gambar baru ke folder yang sama
        $path = $request->file('gambar')->store('produk-images', 'public');
        $produk->gambar = $path;
    }

    // simpan perubahan
    $produk->save();

    return redirect()->route('produk.index')
                     ->with('success', 'Produk berhasil diperbarui!');
}




    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produk $produk)
    {
        $produk = Produk::findOrFail($produk->id);
        $produk->delete();
        return redirect('seller')->with('success', 'Produk berhasil dihapus!');
    }

}
