<x-app-layout>
    <div class="p-8">
        <div class="p-4 rounded-lg border-2 border-dashed border-gray-200 text-white">
            <h3>Halo, {{ Auth::user()->name }}</h3>
        </div>

        <div class="p-4 rounded-lg mt-2 border-2 border-dashed border-gray-200">
            <div class="flex flex-row justify-between items-center text-white">
                <div>
                    <h1 class="font-bold">Kelola Produk</h1>
                    <p class="text-xs">Klik button disamping untuk menambahkan produk</p>
                </div>
                <a href="{{ route('produk.create') }}" class="bg-slate-800 p-2 rounded">
                    Tambah Produk
                </a>    
            </div>
        </div>  
        
        <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5">
            <div class="mx-auto px-4 lg:px-12">
                <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="px-4 py-3">NO</th>
                                    <th scope="col" class="px-4 py-3">Nama Barang</th>
                                    <th scope="col" class="px-4 py-3">Harga</th>
                                    <th scope="col" class="px-4 py-3">Stok</th>
                                    <th scope="col" class="px-4 py-3">Gambar</th>
                                    <th scope="col" class="px-4 py-3">Status</th>
                                    <th scope="col" class="px-4 py-3">Deskripsi</th>
                                    <th scope="col" class="px-4 py-3">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($produk as $p)
                                <tr class="border-b dark:border-gray-700">
                                    <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        {{ $loop->iteration }}
                                    </th>
                                    <td class="px-4 py-3">{{ $p->nama }}</td>   
                                    <td class="px-4 py-3">${{ number_format($p->harga, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3">{{ $p->stok }}</td>
                                    <td class="px-4 py-3">
                                        @if($p->gambar)
                                            <img src="{{ asset('storage/' . $p->gambar) }}" 
                                                class="w-16 h-16 object-cover rounded-lg border-2 border-gray-200">
                                        @else
                                            <span class="text-gray-500 font-medium">-</span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3">
                                        <span class="px-3 py-1 rounded text-xs
                                            {{ $p->status == 'aktif' ? 'bg-green-500 text-white' : 'bg-red-500 text-white' }}">
                                            {{ ucfirst($p->status) }}
                                        </span>
                                    </td>                            
                                    <td class="px-4 py-3">{{ $p->deskripsi }}</td>  

                                    <!-- 🛠️ Kolom Aksi -->
                                    <td class="px-4 py-3 flex space-x-2">
                                        <!-- Tombol Edit -->
                                        <a href="{{ route('produk.edit', $p->id) }}" 
                                           class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs">
                                            Edit
                                        </a>

                                        <!-- Tombol Delete -->
                                        <form action="{{ route('produk.destroy', $p->id) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Yakin mau hapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-3 text-center text-gray-500 font-medium">
                                        Tidak ada produk tersedia.
                                    </td>                          
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>    
</x-app-layout>
