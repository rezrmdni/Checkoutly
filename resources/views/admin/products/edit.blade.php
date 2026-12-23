<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Produk') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="category_id" :value="__('Kategori')" />
                        <select id="category_id" name="category_id" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('category_id')" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="sku" :value="__('SKU')" />
                            <x-text-input id="sku" name="sku" type="text" class="mt-1 block w-full"
                                          :value="old('sku', $product->sku)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('sku')" />
                        </div>

                        <div>
                            <x-input-label for="stock" :value="__('Stok')" />
                            <x-text-input id="stock" name="stock" type="number" min="0" class="mt-1 block w-full"
                                          :value="old('stock', $product->stock)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('stock')" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="name" :value="__('Nama Produk')" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                                      :value="old('name', $product->name)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="purchase_price" :value="__('Harga Beli (Rp)')" />
                            <x-text-input id="purchase_price" name="purchase_price" type="number" min="0" step="0.01"
                                          class="mt-1 block w-full" :value="old('purchase_price', $product->purchase_price)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('purchase_price')" />
                        </div>

                        <div>
                            <x-input-label for="selling_price" :value="__('Harga Jual (Rp)')" />
                            <x-text-input id="selling_price" name="selling_price" type="number" min="0" step="0.01"
                                          class="mt-1 block w-full" :value="old('selling_price', $product->selling_price)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('selling_price')" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="image" :value="__('Gambar Produk (Kosongkan jika tidak ingin mengubah)')" />
                        @if ($product->image)
                            <div class="mt-2 mb-2">
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     alt="{{ $product->name }}"
                                     class="w-24 h-24 object-cover rounded-md border">
                            </div>
                        @endif
                        <input id="image" name="image" type="file" accept="image/*"
                               class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        <x-input-error class="mt-2" :messages="$errors->get('image')" />
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('admin.products.index') }}"
                           class="text-sm text-gray-600 hover:underline">Batal</a>
                        <x-primary-button>{{ __('Perbarui') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>