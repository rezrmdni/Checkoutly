<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Produk') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="category_id" :value="__('Kategori')" />
                        <select id="category_id" name="category_id" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('category_id')" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="sku" class="block text-sm font-medium text-gray-700">SKU</label>
                            <input type="text" id="sku" disabled
                                value="Auto-generated after saving"
                                class="mt-1 block w-full rounded-md border-gray-200 bg-gray-100 text-gray-500 text-sm cursor-not-allowed">
                        </div>

                        <div>
                            <x-input-label for="stock" :value="__('Stok')" />
                            <x-text-input id="stock" name="stock" type="number" min="0" class="mt-1 block w-full"
                                          :value="old('stock', 0)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('stock')" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="name" :value="__('Nama Produk')" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                                      :value="old('name')" required />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="purchase_price" :value="__('Harga Beli (Rp)')" />
                            <x-text-input id="purchase_price" name="purchase_price" type="number" min="0" step="0.01"
                                          class="mt-1 block w-full" :value="old('purchase_price', 0)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('purchase_price')" />
                        </div>

                        <div>
                            <x-input-label for="selling_price" :value="__('Harga Jual (Rp)')" />
                            <x-text-input id="selling_price" name="selling_price" type="number" min="0" step="0.01"
                                          class="mt-1 block w-full" :value="old('selling_price')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('selling_price')" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="image" :value="__('Gambar Produk (Opsional, maks. 2MB)')" />
                        <input id="image" name="image" type="file" accept="image/*"
                               class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        <x-input-error class="mt-2" :messages="$errors->get('image')" />
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('admin.products.index') }}"
                           class="text-sm text-gray-600 hover:underline">Batal</a>
                        <x-primary-button>{{ __('Simpan') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>