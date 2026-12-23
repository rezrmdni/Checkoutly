<x-app-layout>
    <style>
        .dash-shell {
            background: #f5f6fa;
            min-height: calc(100vh - 4rem);
            padding: 24px 20px;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: #0f172a;
        }
        .dash-container {
            max-width: 1320px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .dash-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .dash-title { font-size: 22px; font-weight: 800; letter-spacing: -0.02em; margin: 0; color: #0f172a; }
        .dash-subtitle { font-size: 13px; color: #64748b; margin: 2px 0 0; }
        .dash-actions { display: flex; flex-wrap: wrap; gap: 10px; }
        .dash-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 16px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .dash-btn-primary {
            background: #4f46e5;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }
        .dash-btn-primary:hover { background: #4338ca; }
        .dash-btn-secondary {
            background: #ffffff;
            color: #334155;
            border: 1px solid #e2e8f0;
        }
        .dash-btn-secondary:hover { background: #f8fafc; }

        .dash-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }
        @media (max-width: 1024px) { .dash-kpi-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 640px) { .dash-kpi-grid { grid-template-columns: 1fr; } }

        .dash-kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 18px 20px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .dash-kpi-label { font-size: 12.5px; font-weight: 600; color: #64748b; }
        .dash-kpi-value { font-size: 24px; font-weight: 800; color: #0f172a; letter-spacing: -0.02em; }
        .dash-kpi-note { font-size: 11.5px; color: #94a3b8; }
        .dash-kpi-warn { color: #e11d48; }

        .dash-main-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }
        @media (max-width: 1024px) { .dash-main-grid { grid-template-columns: 1fr; } }

        .dash-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
        .dash-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        .dash-card-title { font-size: 15px; font-weight: 800; color: #0f172a; margin: 0; }
        .dash-card-link { font-size: 12px; font-weight: 600; color: #4f46e5; text-decoration: none; }
        .dash-card-link:hover { text-decoration: underline; }

        .dash-table-wrap { overflow-x: auto; }
        .dash-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .dash-table th {
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #94a3b8;
            font-weight: 700;
            padding: 8px 10px;
            border-bottom: 1px solid #f1f5f9;
        }
        .dash-table td {
            padding: 11px 10px;
            border-bottom: 1px solid #f8fafc;
            color: #334155;
        }
        .dash-table tr:last-child td { border-bottom: none; }
        .dash-badge {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .dash-badge-method { background: #eef2ff; color: #4f46e5; }
        .dash-badge-low { background: #fff1f2; color: #e11d48; }
        .dash-badge-empty { background: #0f172a; color: #ffffff; }

        .dash-list { display: flex; flex-direction: column; gap: 10px; }
        .dash-list-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
        }
        .dash-item-title { font-size: 13.5px; font-weight: 700; color: #0f172a; margin: 0; }
        .dash-item-sub { font-size: 11.5px; color: #64748b; margin: 2px 0 0; }
        .dash-empty { text-align: center; padding: 24px; color: #94a3b8; font-size: 13px; }
    </style>

    <div class="dash-shell">
        <div class="dash-container">
            {{-- Header --}}
            <div class="dash-header">
                <div>
                    <h1 class="dash-title">Dashboard Admin</h1>
                    <p class="dash-subtitle">Ringkasan operasional Checkoutly • {{ now()->translatedFormat('d F Y') }}</p>
                </div>
                <div class="dash-actions">
                    <a href="{{ route('admin.products.index') }}" class="dash-btn dash-btn-secondary">Kelola Produk</a>
                    <a href="{{ route('admin.categories.index') }}" class="dash-btn dash-btn-secondary">Kategori</a>
                    <a href="{{ route('pos.index') }}" class="dash-btn dash-btn-primary">Buka Kasir (POS)</a>
                </div>
            </div>

            {{-- KPI Cards --}}
            <div class="dash-kpi-grid">
                <div class="dash-kpi-card">
                    <span class="dash-kpi-label">Omzet Hari Ini</span>
                    <span class="dash-kpi-value">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</span>
                    <span class="dash-kpi-note">Total penjualan masuk hari ini</span>
                </div>

                <div class="dash-kpi-card">
                    <span class="dash-kpi-label">Transaksi Hari Ini</span>
                    <span class="dash-kpi-value">{{ $todayTransactions }}</span>
                    <span class="dash-kpi-note">Struk selesai diproses</span>
                </div>

                <div class="dash-kpi-card">
                    <span class="dash-kpi-label">Total Produk</span>
                    <span class="dash-kpi-value">{{ $totalProducts }}</span>
                    <span class="dash-kpi-note">Item terdaftar di katalog</span>
                </div>

                <div class="dash-kpi-card">
                    <span class="dash-kpi-label">Stok Menipis</span>
                    <span class="dash-kpi-value {{ $lowStockCount > 0 ? 'dash-kpi-warn' : '' }}">{{ $lowStockCount }}</span>
                    <span class="dash-kpi-note">Produk dengan stok ≤ 5</span>
                </div>
            </div>

            {{-- Main Content --}}
            <div class="dash-main-grid">
                {{-- Transaksi Terbaru --}}
                <div class="dash-card">
                    <div class="dash-card-header">
                        <h2 class="dash-card-title">Transaksi Terbaru</h2>
                    </div>

                    @if ($recentTransactions->isEmpty())
                        <div class="dash-empty">Belum ada transaksi tercatat.</div>
                    @else
                        <div class="dash-table-wrap">
                            <table class="dash-table">
                                <thead>
                                    <tr>
                                        <th>Invoice</th>
                                        <th>Kasir</th>
                                        <th>Metode</th>
                                        <th>Total</th>
                                        <th>Waktu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recentTransactions as $trx)
                                        <tr>
                                            <td style="font-weight:700; color:#0f172a;">{{ $trx->invoice_number }}</td>
                                            <td>{{ $trx->user->name ?? '-' }}</td>
                                            <td>
                                                <span class="dash-badge dash-badge-method">{{ $trx->payment_method }}</span>
                                            </td>
                                            <td style="font-weight:700; color:#4f46e5;">
                                                Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                                            </td>
                                            <td style="color:#64748b; font-size:12px;">
                                                {{ $trx->created_at->format('d/m H:i') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                {{-- Kolom Kanan: Stok Menipis & Produk Terlaris --}}
                <div style="display:flex; flex-direction:column; gap:20px;">
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <h2 class="dash-card-title">Peringatan Stok Menipis</h2>
                            <a href="{{ route('admin.products.index') }}" class="dash-card-link">Lihat Semua</a>
                        </div>

                        @if ($lowStockProducts->isEmpty())
                            <div class="dash-empty">Semua stok produk aman.</div>
                        @else
                            <div class="dash-list">
                                @foreach ($lowStockProducts as $product)
                                    <div class="dash-list-item">
                                        <div>
                                            <p class="dash-item-title">{{ $product->name }}</p>
                                            <p class="dash-item-sub">{{ $product->category->name ?? '-' }} • {{ $product->sku }}</p>
                                        </div>
                                        <span class="dash-badge {{ $product->stock == 0 ? 'dash-badge-empty' : 'dash-badge-low' }}">
                                            {{ $product->stock == 0 ? 'Habis' : 'Sisa ' . $product->stock }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="dash-card">
                        <div class="dash-card-header">
                            <h2 class="dash-card-title">Produk Terlaris</h2>
                        </div>

                        @if ($topProducts->isEmpty())
                            <div class="dash-empty">Belum ada data penjualan.</div>
                        @else
                            <div class="dash-list">
                                @foreach ($topProducts as $item)
                                    <div class="dash-list-item">
                                        <div>
                                            <p class="dash-item-title">{{ $item->product->name ?? 'Produk Dihapus' }}</p>
                                            <p class="dash-item-sub">Terjual {{ $item->total_sold }} unit</p>
                                        </div>
                                        <span style="font-size:13px; font-weight:800; color:#4f46e5;">
                                            Rp {{ number_format($item->total_revenue, 0, ',', '.') }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>