<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Form Pemesanan Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-lg mx-auto bg-white dark:bg-gray-800 shadow-lg rounded-lg p-6">

            {{-- Gambar Produk --}}
            <div class="flex justify-center mb-6">
                <img src="{{ asset('storage/' . $produk->gambar) }}" 
                     alt="{{ $produk->nama }}" 
                     class="w-64 h-64 object-cover rounded-lg border">
            </div>

            {{-- Form Pesanan --}}
            <form action="{{ route('pembeli.store') }}" method="POST" enctype="multipart/form-data" id="formPemesanan">
                @csrf
                <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                <input type="hidden" id="harga" value="{{ $produk->harga }}">

                {{-- <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300 font-bold">Nama Produk</label>
                    <input type="text" value="{{ $produk->nama }}" disabled
                           class="w-full mt-2 p-2 border rounded-md dark:bg-gray-700 dark:text-white">
                </div> --}}

                <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300 font-bold">Nama Pemesan</label>
                    <input type="text" name="nama_pemesan" required value="{{ Auth::user()->name }}"
                        class="w-full mt-2 p-2 border rounded-md dark:bg-gray-700 dark:text-white" placeholder="Masukkan nama kamu">                        
                </div>


                {{-- <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300 font-bold">Harga Satuan</label>
                    <input type="text" name="harga" value="$ {{ number_format($produk->harga, 0, ',', '.') }}" disabled
                           class="w-full mt-2 p-2 border rounded-md dark:bg-gray-700 dark:text-white">
                </div> --}}

                <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300 font-bold">Jumlah</label>
                    <input type="number" name="jumlah" id="jumlah" min="1" max="{{ $produk->stok }}" value="1" required
                           class="w-full mt-2 p-2 border rounded-md dark:bg-gray-700 dark:text-white">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300 font-bold">Total Harga</label>
                    <input type="text" id="total_harga" value="$ {{ number_format($produk->harga, 0, ',', '.') }}" disabled
                           class="w-full mt-2 p-2 border rounded-md dark:bg-gray-700 dark:text-white">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300 font-bold">Alamat Pengiriman</label>
                    <textarea name="alamat" rows="3" required
                              class="w-full mt-2 p-2 border rounded-md dark:bg-gray-700 dark:text-white"></textarea>
                </div>

                {{-- Kurir --}}
                <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300 font-bold mb-1">Kurir Pengiriman</label>
                    <select name="kurir" class="w-full rounded-lg text-black p-2" required>
                        <option value="" disabled selected hidden>Pilih Kurir Pengiriman</option>
                        <option value="JNE">JNE</option>
                        <option value="POS Indonesia">POS Indonesia</option>
                        <option value="TIKI">TIKI</option>
                        <option value="Gojek">Gojek</option>
                        <option value="Grab">Grab</option>
                    </select>
                </div>

                {{-- Metode Pembayaran --}}
                <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300 font-bold mb-1">Metode Pembayaran</label>
                    <div class="border border-gray-600 rounded-lg">
                        <label class="flex items-center gap-3 p-3 border-b border-gray-600 cursor-pointer">
                            <input type="radio" name="metode_pembayaran" value="COD" checked>
                            <span class="text-white">Bayar di Tempat (COD) — Bayar langsung saat kurir tiba</span>
                        </label>
                        <label class="flex items-center gap-3 p-3 cursor-pointer">
                            <input type="radio" name="metode_pembayaran" value="Transfer">
                            <span class="text-white">Transfer Bank</span>
                        </label>
                    </div>
                </div>

                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Pesan Sekarang
                </button>
            </form>
        </div>
    </div>

    <script>
        const jumlahInput = document.getElementById('jumlah');
        const harga = parseInt(document.getElementById('harga').value);
        const totalHargaField = document.getElementById('total_harga');

        jumlahInput.addEventListener('input', function() {
            const jumlah = parseInt(this.value) || 0;
            const total = harga * jumlah;
            totalHargaField.value = '$ ' + total.toLocaleString('id-ID');
        });
    </script>
</x-app-layout>
