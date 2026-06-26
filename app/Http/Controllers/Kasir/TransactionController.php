<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $transactions = Transaction::with(['items'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('kasir.transactions.index', compact('transactions'));
    }

    public function create()
    {
        $products   = Product::where('stock', '>', 0)->orderBy('name')->get();
        $categories = Product::where('stock', '>', 0)
            ->distinct()->pluck('category')->filter()->sort()->values();
        return view('kasir.transactions.create', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'payment_amount' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $total = 0;
            $itemsData = [];

            foreach ($request->items as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    DB::rollBack();
                    return back()->with('error', "Stok {$product->name} tidak mencukupi. Stok tersedia: {$product->stock} {$product->unit}.")
                                 ->withInput();
                }

                $subtotal = $product->selling_price * $item['quantity'];
                $total += $subtotal;

                $itemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->selling_price,
                    'subtotal' => $subtotal,
                ];

                $product->decrement('stock', $item['quantity']);
            }

            if ($request->payment_amount < $total) {
                DB::rollBack();
                return back()->with('error', 'Jumlah pembayaran kurang dari total belanja.')->withInput();
            }

            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'total_price' => $total,
                'payment_amount' => $request->payment_amount,
                'change_amount' => $request->payment_amount - $total,
                'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . str_pad(Transaction::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT),
            ]);

            foreach ($itemsData as $item) {
                $transaction->items()->create($item);
            }

            DB::commit();
            return redirect()->route('kasir.transactions.show', $transaction)
                ->with('success', 'Transaksi berhasil disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan, transaksi gagal.')->withInput();
        }
    }

    public function show(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        $transaction->load('items.product', 'user');
        return view('kasir.transactions.show', compact('transaction'));
    }
}
