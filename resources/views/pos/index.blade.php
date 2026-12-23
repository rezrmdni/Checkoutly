<x-app-layout>
    <style>
        .pos-shell {
            background: #f5f6fa;
            min-height: calc(100vh - 4rem);
            padding: 24px 20px;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: #0f172a;
        }
        .pos-container {
            max-width: 1320px;
            margin: 0 auto;
        }
        .pos-alert {
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 16px;
        }
        .pos-alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
        .pos-alert-error { background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; }

        .pos-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 370px;
            gap: 24px;
            align-items: start;
        }
        @media (max-width: 1024px) {
            .pos-layout { grid-template-columns: 1fr; }
        }

        .pos-header-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 16px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
            margin-bottom: 16px;
        }
        .pos-title { font-size: 20px; font-weight: 800; letter-spacing: -0.02em; color: #0f172a; margin: 0; }
        .pos-subtitle { font-size: 12.5px; color: #64748b; margin: 2px 0 0; }

        .pos-search-form {
            display: flex;
            align-items: center;
            gap: 8px;
            flex: 1;
            max-width: 420px;
            min-width: 240px;
        }
        .pos-search-wrap {
            position: relative;
            flex: 1;
        }
        .pos-search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #94a3b8;
            pointer-events: none;
        }
        .pos-search-input {
            width: 100%;
            padding: 9px 12px 9px 36px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            font-size: 13.5px;
            color: #0f172a;
            outline: none;
            transition: all 0.15s ease;
        }
        .pos-search-input:focus {
            background: #ffffff;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
        }
        .pos-btn-dark {
            padding: 9px 16px;
            border-radius: 12px;
            background: #0f172a;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: background 0.15s;
        }
        .pos-btn-dark:hover { background: #1e293b; }
        .pos-btn-ghost {
            padding: 9px 12px;
            border-radius: 12px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            color: #475569;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
        }
        .pos-btn-ghost:hover { background: #f8fafc; }

        .pos-pills {
            display: flex;
            align-items: center;
            gap: 8px;
            overflow-x: auto;
            padding-bottom: 4px;
            margin-bottom: 18px;
        }
        .pos-pill {
            flex-shrink: 0;
            padding: 7px 16px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #475569;
            transition: all 0.15s ease;
        }
        .pos-pill:hover { border-color: #cbd5e1; color: #0f172a; }
        .pos-pill-active {
            background: #4f46e5;
            border-color: #4f46e5;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }

        .pos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(195px, 1fr));
            gap: 16px;
        }
        .pos-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            text-align: left;
            padding: 0;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
        }
        .pos-card:hover {
            transform: translateY(-2px);
            border-color: #6366f1;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
        }
        .pos-card-media {
            position: relative;
            width: 100%;
            aspect-ratio: 4 / 3;
            background: linear-gradient(135deg, #eef2ff 0%, #f1f5f9 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .pos-card-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .pos-placeholder-icon {
            width: 34px;
            height: 34px;
            color: #94a3b8;
        }
        .pos-stock-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(6px);
            border: 1px solid #e2e8f0;
            color: #334155;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
        }
        .pos-card-body {
            padding: 12px 14px 14px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 1;
        }
        .pos-card-meta {
            font-size: 11px;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }
        .pos-card-name {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.3;
            margin: 0;
        }
        .pos-card-price {
            font-size: 15px;
            font-weight: 800;
            color: #4f46e5;
            margin-top: auto;
            padding-top: 6px;
        }

        /* Cart Sidebar */
        .pos-cart {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
            position: sticky;
            top: 20px;
        }
        .pos-cart-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }
        .pos-cart-title { font-size: 16px; font-weight: 800; color: #0f172a; margin: 0; }
        .pos-cart-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #eef2ff;
            color: #4f46e5;
            font-size: 11px;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 999px;
            margin-left: 6px;
        }
        .pos-clear-btn {
            background: none;
            border: none;
            color: #e11d48;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        .pos-cart-list {
            max-height: 290px;
            overflow-y: auto;
            padding: 12px 0;
        }
        .pos-cart-empty {
            text-align: center;
            padding: 36px 12px;
            color: #94a3b8;
            font-size: 13px;
        }
        .pos-cart-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 0;
            border-bottom: 1px dashed #e2e8f0;
        }
        .pos-cart-item:last-child { border-bottom: none; }
        .pos-item-name { font-size: 13.5px; font-weight: 700; color: #0f172a; margin: 0; }
        .pos-item-price { font-size: 11.5px; color: #64748b; margin: 2px 0 0; }
        .pos-stepper {
            display: inline-flex;
            align-items: center;
            background: #f1f5f9;
            border-radius: 10px;
            padding: 2px;
        }
        .pos-stepper button {
            width: 24px;
            height: 24px;
            border: none;
            background: transparent;
            border-radius: 8px;
            font-weight: 800;
            color: #334155;
            cursor: pointer;
        }
        .pos-stepper button:hover { background: #ffffff; }
        .pos-stepper input {
            width: 34px;
            height: 24px;
            text-align: center;
            font-size: 12px;
            font-weight: 700;
            border: none;
            background: transparent;
            padding: 0;
            color: #0f172a;
        }
        .pos-item-total { font-size: 12.5px; font-weight: 800; color: #0f172a; text-align: right; margin: 0; }
        .pos-item-remove { background: none; border: none; color: #f43f5e; font-size: 11px; cursor: pointer; padding: 0; }

        .pos-summary {
            border-top: 1px solid #f1f5f9;
            padding-top: 14px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .pos-total-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
        }
        .pos-total-label { font-size: 13px; font-weight: 600; color: #64748b; }
        .pos-total-value { font-size: 24px; font-weight: 800; color: #0f172a; letter-spacing: -0.02em; }

        .pos-label { display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px; }
        .pos-method-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }
        .pos-method-btn {
            padding: 8px 6px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s;
        }
        .pos-method-active {
            background: #4f46e5;
            border-color: #4f46e5;
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(79, 70, 229, 0.25);
        }

        .pos-input-money {
            width: 100%;
            padding: 10px 12px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
            outline: none;
        }
        .pos-input-money:focus {
            background: #ffffff;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
        }
        .pos-quick-row {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 8px;
        }
        .pos-quick-btn {
            padding: 5px 10px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #334155;
            font-size: 11.5px;
            font-weight: 600;
            cursor: pointer;
        }
        .pos-quick-btn:hover { background: #e2e8f0; }
        .pos-quick-exact { background: #eef2ff; border-color: #c7d2fe; color: #4f46e5; }

        .pos-change-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }
        .pos-pay-btn {
            width: 100%;
            padding: 13px;
            border-radius: 14px;
            border: none;
            background: #4f46e5;
            color: #ffffff;
            font-size: 14.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.28);
            transition: background 0.15s, transform 0.1s;
        }
        .pos-pay-btn:hover:not(:disabled) { background: #4338ca; transform: translateY(-1px); }
        .pos-pay-btn:disabled { opacity: 0.45; cursor: not-allowed; box-shadow: none; }
    </style>

    <div class="pos-shell" x-data="posApp()">
        <div class="pos-container">
            @if (session('success'))
                <div class="pos-alert pos-alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="pos-alert pos-alert-error">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="pos-alert pos-alert-error">
                    <ul style="margin:0; padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="pos-layout">
                {{-- Kiri: Katalog Produk --}}
                <div>
                    <div class="pos-header-card">
                        <div>
                            <h1 class="pos-title">Checkoutly POS</h1>
                            <p class="pos-subtitle">Pilih menu atau produk untuk masuk ke keranjang</p>
                        </div>

                        <form action="{{ route('pos.index') }}" method="GET" class="pos-search-form">
                            @if (request('category_id'))
                                <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                            @endif
                            <div class="pos-search-wrap">
                                <svg class="pos-search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                                </svg>
                                <input type="text" name="search" value="{{ request('search') }}"
                                       placeholder="Cari nama produk atau SKU..." class="pos-search-input">
                            </div>
                            <button type="submit" class="pos-btn-dark">Cari</button>
                            @if (request('search') || request('category_id'))
                                <a href="{{ route('pos.index') }}" class="pos-btn-ghost">Reset</a>
                            @endif
                        </form>
                    </div>

                    {{-- Filter Kategori --}}
                    <div class="pos-pills">
                        <a href="{{ route('pos.index', request()->only('search')) }}"
                           class="pos-pill {{ !request('category_id') ? 'pos-pill-active' : '' }}">
                            Semua
                        </a>
                        @foreach ($categories as $category)
                            <a href="{{ route('pos.index', array_merge(request()->only('search'), ['category_id' => $category->id])) }}"
                               class="pos-pill {{ request('category_id') == $category->id ? 'pos-pill-active' : '' }}">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>

                    {{-- Grid Kartu Produk --}}
                    <div class="pos-grid">
                        @forelse ($products as $product)
                            <button type="button" class="pos-card"
                                    @click="addToCart({
                                        id: {{ $product->id }},
                                        name: @js($product->name),
                                        price: {{ (float) $product->selling_price }},
                                        stock: {{ $product->stock }}
                                    })">
                                <div class="pos-card-media">
                                    @if ($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                    @else
                                        <svg class="pos-placeholder-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0l-3-3m3 3l3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                                        </svg>
                                    @endif
                                    <span class="pos-stock-badge">Stok {{ $product->stock }}</span>
                                </div>

                                <div class="pos-card-body">
                                    <span class="pos-card-meta">{{ $product->category->name ?? '-' }} • {{ $product->sku }}</span>
                                    <h3 class="pos-card-name">{{ $product->name }}</h3>
                                    <div class="pos-card-price">
                                        Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                    </div>
                                </div>
                            </button>
                        @empty
                            <div style="grid-column: 1 / -1; background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:48px; text-align:center; color:#64748b; font-size:14px;">
                                Tidak ada produk yang tersedia.
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Kanan: Keranjang & Pembayaran --}}
                <aside class="pos-cart">
                    <div class="pos-cart-header">
                        <h2 class="pos-cart-title">
                            Pesanan
                            <span class="pos-cart-badge" x-show="cart.length > 0"
                                  x-text="cart.reduce((s, i) => s + i.qty, 0)"></span>
                        </h2>
                        <button type="button" class="pos-clear-btn" x-show="cart.length > 0" @click="clearCart()">
                            Kosongkan
                        </button>
                    </div>

                    <div class="pos-cart-list">
                        <template x-if="cart.length === 0">
                            <div class="pos-cart-empty">
                                <svg style="width:40px; height:40px; margin:0 auto 8px; color:#cbd5e1;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>
                                </svg>
                                Keranjang masih kosong.<br>Klik produk di sebelah kiri.
                            </div>
                        </template>

                        <template x-for="(item, index) in cart" :key="item.id">
                            <div class="pos-cart-item">
                                <div style="flex:1; min-width:0;">
                                    <p class="pos-item-name" x-text="item.name"></p>
                                    <p class="pos-item-price" x-text="formatRupiah(item.price)"></p>
                                </div>

                                <div class="pos-stepper">
                                    <button type="button" @click="decreaseQty(index)">-</button>
                                    <input type="number" min="1" :max="item.stock" x-model.number="item.qty" @change="validateQty(index)">
                                    <button type="button" @click="increaseQty(index)">+</button>
                                </div>

                                <div style="min-width:74px; text-align:right;">
                                    <p class="pos-item-total" x-text="formatRupiah(item.price * item.qty)"></p>
                                    <button type="button" class="pos-item-remove" @click="removeItem(index)">Hapus</button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <form action="{{ route('pos.store') }}" method="POST" class="pos-summary">
                        @csrf

                        <template x-for="(item, index) in cart" :key="'input-' + item.id">
                            <div>
                                <input type="hidden" :name="`items[${index}][product_id]`" :value="item.id">
                                <input type="hidden" :name="`items[${index}][qty]`" :value="item.qty">
                            </div>
                        </template>

                        <div class="pos-total-row">
                            <span class="pos-total-label">Total Tagihan</span>
                            <span class="pos-total-value" x-text="formatRupiah(totalAmount())"></span>
                        </div>

                        <div>
                            <label class="pos-label">Metode Pembayaran</label>
                            <div class="pos-method-grid">
                                <button type="button" @click="paymentMethod = 'cash'"
                                        :class="paymentMethod === 'cash' ? 'pos-method-btn pos-method-active' : 'pos-method-btn'">Cash</button>
                                <button type="button" @click="paymentMethod = 'qris'"
                                        :class="paymentMethod === 'qris' ? 'pos-method-btn pos-method-active' : 'pos-method-btn'">QRIS</button>
                                <button type="button" @click="paymentMethod = 'transfer'"
                                        :class="paymentMethod === 'transfer' ? 'pos-method-btn pos-method-active' : 'pos-method-btn'">Transfer</button>
                            </div>
                            <input type="hidden" name="payment_method" :value="paymentMethod">
                        </div>

                        <div>
                            <label for="paid_amount" class="pos-label">Nominal Bayar (Rp)</label>
                            <input type="number" id="paid_amount" name="paid_amount" min="0" step="100"
                                   x-model.number="paidAmount" placeholder="0" class="pos-input-money">
                            <div class="pos-quick-row" x-show="cart.length > 0">
                                <button type="button" class="pos-quick-btn pos-quick-exact" @click="paidAmount = totalAmount()">Uang Pas</button>
                                <button type="button" class="pos-quick-btn" @click="paidAmount = 20000">20rb</button>
                                <button type="button" class="pos-quick-btn" @click="paidAmount = 50000">50rb</button>
                                <button type="button" class="pos-quick-btn" @click="paidAmount = 100000">100rb</button>
                            </div>
                        </div>

                        <div class="pos-change-box">
                            <span style="font-size:12.5px; font-weight:600; color:#64748b;">Kembalian</span>
                            <span style="font-size:15px; font-weight:800;"
                                  :style="changeAmount() < 0 ? 'color:#e11d48' : 'color:#059669'"
                                  x-text="formatRupiah(Math.max(0, changeAmount()))"></span>
                        </div>

                        <button type="submit" class="pos-pay-btn"
                                :disabled="cart.length === 0 || paidAmount < totalAmount()">
                            Bayar Sekarang
                        </button>
                    </form>
                </aside>
            </div>
        </div>
    </div>

    <script>
        function posApp() {
            return {
                cart: [],
                paymentMethod: 'cash',
                paidAmount: 0,

                addToCart(product) {
                    const existing = this.cart.find(item => item.id === product.id);
                    if (existing) {
                        if (existing.qty < product.stock) {
                            existing.qty++;
                        } else {
                            alert('Jumlah sudah mencapai batas stok (' + product.stock + ').');
                        }
                    } else {
                        this.cart.push({
                            id: product.id,
                            name: product.name,
                            price: product.price,
                            stock: product.stock,
                            qty: 1,
                        });
                    }
                },
                increaseQty(index) {
                    if (this.cart[index].qty < this.cart[index].stock) {
                        this.cart[index].qty++;
                    }
                },
                decreaseQty(index) {
                    if (this.cart[index].qty > 1) {
                        this.cart[index].qty--;
                    } else {
                        this.removeItem(index);
                    }
                },
                validateQty(index) {
                    if (!this.cart[index].qty || this.cart[index].qty < 1) {
                        this.cart[index].qty = 1;
                    } else if (this.cart[index].qty > this.cart[index].stock) {
                        this.cart[index].qty = this.cart[index].stock;
                    }
                },
                removeItem(index) {
                    this.cart.splice(index, 1);
                },
                clearCart() {
                    this.cart = [];
                    this.paidAmount = 0;
                },
                totalAmount() {
                    return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
                },
                changeAmount() {
                    return (this.paidAmount || 0) - this.totalAmount();
                },
                formatRupiah(value) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(value || 0);
                }
            }
        }
    </script>
</x-app-layout>