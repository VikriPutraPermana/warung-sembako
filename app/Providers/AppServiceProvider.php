<?php

namespace App\Providers;

use App\Models\Product;
use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('*', function ($view) {
            if (auth()->check()) {
                $lowStockCount = Product::where('stock', '<=', DB::raw('min_stock'))->count();
                $lowStockItems = Product::where('stock', '<=', DB::raw('min_stock'))
                    ->orderBy('stock')->limit(8)->get();
                $view->with(compact('lowStockCount', 'lowStockItems'));
            }

            // Store settings tersedia di semua view
            $storeSettings = [
                'name'    => Setting::get('store_name',    'Warung Sembako Ahmad'),
                'address' => Setting::get('store_address', ''),
                'phone'   => Setting::get('store_phone',   ''),
                'owner'   => Setting::get('store_owner',   ''),
                'note'    => Setting::get('store_note',    'Terima kasih telah berbelanja!'),
            ];
            $view->with('storeSettings', $storeSettings);
        });
    }
}
