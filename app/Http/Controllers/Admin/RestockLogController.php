<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\RestockLog;
use Illuminate\Http\Request;

class RestockLogController extends Controller
{
    public function index(Request $request)
    {
        $query = RestockLog::with(['product', 'user'])->latest();

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        $logs     = $query->paginate(20)->withQueryString();
        $products = Product::orderBy('name')->get(['id', 'name']);

        return view('admin.restock-logs.index', compact('logs', 'products'));
    }
}
