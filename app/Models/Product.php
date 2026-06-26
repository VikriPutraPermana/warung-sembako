<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'image',
        'category',
        'unit',
        'purchase_price',
        'selling_price',
        'stock',
        'min_stock',
    ];

    public function getImageUrlAttribute(): string
    {
        if ($this->image && file_exists(storage_path('app/public/' . $this->image))) {
            return asset('storage/' . $this->image);
        }
        return asset('images/no-image.png');
    }

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
    ];

    public function isLowStock(): bool
    {
        return $this->stock <= $this->min_stock;
    }

    public function transactionItems()
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function restockLogs()
    {
        return $this->hasMany(RestockLog::class);
    }
}
