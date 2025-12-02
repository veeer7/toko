<x-app-layout>
    <div class="p-8 text-white">
        <div class="p-4 rounded-lg border border-gray-400">
            <h1 class="font-bold text-xl mb-4">Tambah Produk</h1>

            <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
                @csrf

                <div class="flex flex-col"> 
                    <label for="nama">Nama Barang</label>
                    <input name="nama" type="text" class="rounded-lg border border-gray-300 bg-gray-900" placeholder="Ketik Nama Barang">
                </div>

                <div class="flex flex-col"> 
                    <label for="harga">Harga Barang</label>
                    <input name="harga" type="number" class="rounded-lg border border-gray-300 bg-gray-900" placeholder="Ketik Harga Barang">
                </div>

                <div class="flex flex-col"> 
                    <label for="stok">Stok Barang</label>
                    <input name="stok" type="number" class="rounded-lg border border-gray-300 bg-gray-900" placeholder="Ketik Stok Barang">
                </div>

                <div class="flex flex-col"> 
                    <label for="gambar">Gambar Barang</label>
                    <input name="gambar" type="file" class="rounded-lg border border-gray-300 bg-gray-900">
                </div>

                <div class="flex flex-col"> 
                    <label for="status">Status Barang</label>
                    <select name="status" id="status" class="rounded-lg border border-gray-300 bg-gray-900">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>

                <div class="flex flex-col"> 
                    <label for="deskripsi">Deskripsi Barang</label>
                    <input name="deskripsi" type="text" class="rounded-lg border border-gray-300 bg-gray-900" placeholder="Ketik Deskripsi Barang">
                </div>

                <!-- Tombol Submit -->
                <div class="flex justify-end mt-4">
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg text-white font-semibold">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
