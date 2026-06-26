<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function show(Transaction $transaction)
    {
        $transaction->load('items.product', 'user');
        return view('admin.transactions.show', compact('transaction'));
    }

    public function cancel(Request $request, Transaction $transaction)
    {
        if ($transaction->isCancelled()) {
            return back()->with('error', 'Transaksi sudah dibatalkan sebelumnya.');
        }

        $request->validate([
            'cancelled_reason' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            foreach ($transaction->items as $item) {
                $item->product->increment('stock', $item->quantity);
            }

            $transaction->update([
                'status'           => 'cancelled',
                'cancelled_reason' => $request->input('cancelled_reason', 'Dibatalkan oleh admin'),
            ]);

            DB::commit();
            return back()->with('success', 'Transaksi berhasil dibatalkan dan stok telah dikembalikan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membatalkan transaksi.');
        }
    }
}
