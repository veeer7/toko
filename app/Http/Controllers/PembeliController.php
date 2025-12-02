<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pemesanan;
use Illuminate\Support\Facades\DB;

class PembeliController extends Controller
{
    // form pesanan
    public function create($id)
    {
        //
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $data = $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'nama_pemesan' => 'required|string|max:255',
            'alamat' => 'required|string|max:500',
            'jumlah' => 'required|integer|min:1',
            'kurir' => 'required|in:JNE,POS Indonesia,TIKI,Gojek,Grab', 
            'metode_pembayaran' => 'required|string|max:100',
        ]);

        $produk = Produk::where('status', 'aktif')->findOrFail($data['produk_id']);

        $harga = (int) $produk->harga;
        $jumlah = (int) $data['jumlah'];
        $total_harga = $harga * $jumlah;

        DB::transaction(function () use ($request, $jumlah, $total_harga, $produk) {
            Pemesanan::create([
                'user_id' => Auth::id(),
                'produk_id' => $produk->id,
                'nama_pemesan' => $request->nama_pemesan,
                'alamat' => $request->alamat,
                'jumlah' => $request->jumlah,
                'kurir' => $request->kurir,
                'metode_pembayaran' => $request->metode_pembayaran,
                'total_harga' => $total_harga,
                'status' => 'pending',
            ]);

            $produk->update([
                'stok' => $produk->stok - $jumlah,
            ]);

        });


        return redirect()->route('dashboard')->with('success', 'Pesanan berhasil dibuat!');
    }

    public function riwayat()
    {
    $user = Auth::user();

    // ambil semua pesanan berdasarkan user login
    $riwayat = Pemesanan::with('produk')
        ->where('user_id', $user->id)
        ->orderBy('created_at', 'desc')
        ->get();

    return view('pembeli.riwayat', compact('riwayat'));
    }


    public function index()
    {
        //
    }

    public function show($id)
    {
        $produk = Produk::findOrFail($id);
        return view('pembeli.create', compact('produk'));
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
