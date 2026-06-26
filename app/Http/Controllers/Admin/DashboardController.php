<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts    = Product::count();
        $lowStockProducts = Product::where('stock', '<=', DB::raw('min_stock'))->count();
        $totalKasir       = User::where('role', 'kasir')->count();

        $today             = now()->toDateString();
        $todaySales        = Transaction::whereDate('created_at', $today)->where('status', 'completed')->sum('total_price');
        $todayTransactions = Transaction::whereDate('created_at', $today)->where('status', 'completed')->count();
        $monthlySales      = Transaction::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)->where('status', 'completed')->sum('total_price');

        $recentTransactions = Transaction::with('user')->latest()->limit(5)->get();
        $lowStockAlerts     = Product::where('stock', '<=', DB::raw('min_stock'))->orderBy('stock')->limit(5)->get();

        // Grafik 7 hari terakhir
        $chartLabels = [];
        $chartData   = [];
        for ($i = 6; $i >= 0; $i--) {
            $date          = now()->subDays($i);
            $chartLabels[] = $date->format('d/m');
            $chartData[]   = (float) Transaction::whereDate('created_at', $date->toDateString())
                ->where('status', 'completed')->sum('total_price');
        }

        // Produk terlaris
        $topProducts = TransactionItem::select('product_id',
                DB::raw('SUM(quantity) as total_sold'),
                DB::raw('SUM(subtotal) as total_revenue'))
            ->whereHas('transaction', fn($q) => $q->where('status', 'completed'))
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProducts', 'lowStockProducts', 'totalKasir',
            'todaySales', 'todayTransactions', 'monthlySales',
            'recentTransactions', 'lowStockAlerts',
            'chartLabels', 'chartData', 'topProducts'
        ));
    }
}
