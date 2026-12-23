<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('pos.index');
        }

        $today = now()->toDateString();

        $todayRevenue = Transaction::whereDate('created_at', $today)->sum('total_amount');
        $todayTransactions = Transaction::whereDate('created_at', $today)->count();
        $totalProducts = Product::count();
        $lowStockProducts = Product::with('category')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(6)
            ->get();
        $lowStockCount = Product::where('stock', '<=', 5)->count();

        $recentTransactions = Transaction::with('user')
            ->latest()
            ->take(6)
            ->get();

        $topProducts = TransactionItem::select('product_id', DB::raw('SUM(qty) as total_sold'), DB::raw('SUM(subtotal) as total_revenue'))
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'todayRevenue',
            'todayTransactions',
            'totalProducts',
            'lowStockCount',
            'lowStockProducts',
            'recentTransactions',
            'topProducts'
        ));
    }
}