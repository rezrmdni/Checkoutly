<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Produk') }}
            </h2>
            <a href="{{ route('admin.products.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                + Tambah Produk
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="p-4 bg-green-100 border border-green-300 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Form Pencarian & Filter Kategori --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nama produk atau SKU..."
                           class="w-full sm:w-1/2 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">

                    <select name="category_id"
                            class="w-full sm:w-1/4 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="px-4 py-2 bg-gray-800 text-white text-sm font-medium rounded-md hover:bg-gray-700">
                            Filter
                        </button>
                        <a href="{{ route('admin.products.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-300">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            {{-- Tabel Produk --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2 px-3">Gambar</th>
                                <th class="py-2 px-3">SKU</th>
                                <th class="py-2 px-3">Nama Produk</th>
                                <th class="py-2 px-3">Kategori</th>
                                <th class="py-2 px-3">Harga Beli</th>
                                <th class="py-2 px-3">Harga Jual</th>
                                <th class="py-2 px-3">Stok</th>
                                <th class="py-2 px-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-2 px-3">
                                        @if ($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}"
                                                 alt="{{ $product->name }}"
                                                 class="w-12 h-12 object-cover rounded-md border">
                                        @else
                                            <div class="w-12 h-12 bg-gray-100 rounded-md border flex items-center justify-center text-xs text-gray-400">
                                                No Img
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-2 px-3 text-sm text-gray-600">{{ $product->sku }}</td>
                                    <td class="py-2 px-3 font-medium">{{ $product->name }}</td>
                                    <td class="py-2 px-3 text-sm">{{ $product->category->name ?? '-' }}</td>
                                    <td class="py-2 px-3 text-sm">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                                    <td class="py-2 px-3 text-sm font-medium">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                                    <td class="py-2 px-3 text-sm">{{ $product->stock }}</td>
                                    <td class="py-2 px-3 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('admin.products.edit', $product) }}"
                                           class="text-indigo-600 hover:underline text-sm">Edit</a>
                                        <form action="{{ route('admin.products.destroy', $product) }}"
                                              method="POST" class="inline"
                                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline text-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-4 text-center text-gray-500">
                                        Belum ada data produk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>