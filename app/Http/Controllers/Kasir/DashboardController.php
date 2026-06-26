<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        $userId = Auth::id();

        $myTodayTransactions = Transaction::where('user_id', $userId)
            ->whereDate('created_at', $today)
            ->count();

        $myTodaySales = Transaction::where('user_id', $userId)
            ->whereDate('created_at', $today)
            ->sum('total_price');

        $recentTransactions = Transaction::with('items')
            ->where('user_id', $userId)
            ->latest()
            ->limit(5)
            ->get();

        $totalProducts = Product::where('stock', '>', 0)->count();

        return view('kasir.dashboard', compact(
            'myTodayTransactions', 'myTodaySales',
            'recentTransactions', 'totalProducts'
        ));
    }
}
