<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Product;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $transactions = Transaction::with(['user', 'items.product'])
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $totalRevenue = Transaction::whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->sum('total_price');

        $totalTransactions = Transaction::whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->count();

        $totalProfit = TransactionItem::whereHas('transaction', function ($q) use ($month, $year) {
            $q->whereMonth('created_at', $month)->whereYear('created_at', $year);
        })->selectRaw('SUM((price - products.purchase_price) * quantity) as profit')
          ->join('products', 'transaction_items.product_id', '=', 'products.id')
          ->value('profit') ?? 0;

        return view('admin.reports.index', compact(
            'transactions', 'totalRevenue', 'totalTransactions', 'totalProfit', 'month', 'year'
        ));
    }

    public function daily(Request $request)
    {
        $date = $request->input('date', now()->toDateString());

        $transactions = Transaction::with(['user', 'items.product'])
            ->whereDate('created_at', $date)
            ->latest()
            ->get();

        $totalRevenue = $transactions->sum('total_price');
        $totalTransactions = $transactions->count();

        return view('admin.reports.daily', compact('transactions', 'totalRevenue', 'totalTransactions', 'date'));
    }

    public function export(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $transactions = Transaction::with(['user', 'items.product'])
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->latest()
            ->get();

        $filename = "laporan-penjualan-{$year}-{$month}.csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($transactions) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No Invoice', 'Tanggal', 'Kasir', 'Total', 'Bayar', 'Kembalian']);

            foreach ($transactions as $trx) {
                fputcsv($file, [
                    $trx->invoice_number,
                    $trx->created_at->format('d/m/Y H:i'),
                    $trx->user->name,
                    $trx->total_price,
                    $trx->payment_amount,
                    $trx->change_amount,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
