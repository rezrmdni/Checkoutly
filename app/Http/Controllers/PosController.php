<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PosController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $products = Product::with('category')
            ->where('stock', '>', 0)
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'ilike', "%{$search}%")
                      ->orWhere('sku', 'ilike', "%{$search}%");
                });
            })
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->orderBy('name')
            ->get();

        return view('pos.index', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', 'in:cash,qris,transfer'],
            'paid_amount' => ['required', 'numeric', 'min:0'],
        ]);

        try {
            $transaction = DB::transaction(function () use ($validated) {
                $totalAmount = 0;
                $lineItems = [];

                foreach ($validated['items'] as $item) {
                    $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                    if ($product->stock < $item['qty']) {
                        throw new \RuntimeException("Stok {$product->name} tidak cukup (sisa {$product->stock}).");
                    }

                    $subtotal = $product->selling_price * $item['qty'];
                    $totalAmount += $subtotal;

                    $lineItems[] = [
                        'product' => $product,
                        'qty' => $item['qty'],
                        'unit_price' => $product->selling_price,
                        'subtotal' => $subtotal,
                    ];
                }

                if ($validated['paid_amount'] < $totalAmount) {
                    throw new \RuntimeException('Nominal bayar kurang dari total belanja.');
                }

                $invoiceNumber = 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

                $transaction = Transaction::create([
                    'invoice_number' => $invoiceNumber,
                    'user_id' => auth()->id(),
                    'total_amount' => $totalAmount,
                    'paid_amount' => $validated['paid_amount'],
                    'change_amount' => $validated['paid_amount'] - $totalAmount,
                    'payment_method' => $validated['payment_method'],
                    'status' => 'completed',
                ]);

                foreach ($lineItems as $line) {
                    TransactionItem::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $line['product']->id,
                        'qty' => $line['qty'],
                        'unit_price' => $line['unit_price'],
                        'subtotal' => $line['subtotal'],
                    ]);

                    $line['product']->decrement('stock', $line['qty']);
                }

                return $transaction;
            });

            return redirect()
                ->route('pos.index')
                ->with('success', "Transaksi {$transaction->invoice_number} berhasil! Kembalian: Rp " . number_format($transaction->change_amount, 0, ',', '.'));
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }
}