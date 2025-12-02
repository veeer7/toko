<x-app-layout>

<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md my-5">
    <h2 class="text-2xl font-semibold mb-4 text-gray-800">Edit Produk</h2>

    <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Nama Produk --}}
        <div class="mb-4">
            <label for="nama" class="block text-sm font-medium text-gray-700">Nama Produk</label>
            <input type="text" name="nama" id="nama"
                value="{{ old('nama', $produk->nama) }}"
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                required>
        </div>

        {{-- Harga --}}
        <div class="mb-4">
            <label for="harga" class="block text-sm font-medium text-gray-700">Harga</label>
            <input type="number" name="harga" id="harga"
                value="{{ old('harga', $produk->harga) }}"
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                required>
        </div>

        {{-- Stok --}}
        <div class="mb-4">
            <label for="stok" class="block text-sm font-medium text-gray-700">Stok</label>
            <input type="number" name="stok" id="stok"
                value="{{ old('stok', $produk->stok) }}"
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                required>
        </div>

        {{-- Status --}}
        <div class="mb-4">
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select name="status" id="status"
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                required>
                <option value="aktif" {{ old('status', $produk->status) == 'aktif' ? 'selected' : '' }}>aktif</option>
                <option value="nonaktif" {{ old('status', $produk->status) == 'nonaktif' ? 'selected' : '' }}>nonaktif</option>
            </select>

        {{-- Gambar --}}
        <div class="mb-4">
            <label for="gambar" class="block text-sm font-medium text-gray-700">Gambar</label>
            <input type="file" name="gambar" id="gambar"
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">

            @if ($produk->gambar)
                <div class="mt-3">
                    <p class="text-sm text-gray-600 mb-1">Gambar saat ini:</p>
                    <img src="{{ asset('./storage/' . $produk->gambar) }}"
                         alt="Gambar Produk"
                         class="w-24 h-24 object-cover rounded-md border">
                </div>
            @endif
        </div>

        {{-- Deskripsi --}}
        <div class="mb-4">
            <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" rows="4"
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                required>{{ old('deskripsi', $produk->deskripsi) }}</textarea>
        </div>

        {{-- Tombol --}}
        <div class="flex justify-between">
            <a href="{{ route('produk.index') }}"
               class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">Batal</a>

            <button type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Update Produk
            </button>
        </div>
    </form>
</div>
</x-app-layout>
