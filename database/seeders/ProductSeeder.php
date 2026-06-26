<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Beras
            ['name' => 'Beras Premium 5kg', 'category' => 'Beras', 'unit' => 'karung', 'purchase_price' => 62000, 'selling_price' => 68000, 'stock' => 80, 'min_stock' => 10],
            ['name' => 'Beras Medium 5kg', 'category' => 'Beras', 'unit' => 'karung', 'purchase_price' => 52000, 'selling_price' => 58000, 'stock' => 100, 'min_stock' => 10],
            ['name' => 'Beras IR64 25kg', 'category' => 'Beras', 'unit' => 'karung', 'purchase_price' => 250000, 'selling_price' => 270000, 'stock' => 30, 'min_stock' => 5],
            ['name' => 'Beras Pulen 1kg', 'category' => 'Beras', 'unit' => 'kg', 'purchase_price' => 13000, 'selling_price' => 15000, 'stock' => 50, 'min_stock' => 10],

            // Minyak Goreng
            ['name' => 'Minyak Goreng Bimoli 1L', 'category' => 'Minyak Goreng', 'unit' => 'botol', 'purchase_price' => 14000, 'selling_price' => 16000, 'stock' => 60, 'min_stock' => 10],
            ['name' => 'Minyak Goreng Tropical 2L', 'category' => 'Minyak Goreng', 'unit' => 'botol', 'purchase_price' => 27000, 'selling_price' => 30000, 'stock' => 45, 'min_stock' => 8],
            ['name' => 'Minyak Goreng Curah 1kg', 'category' => 'Minyak Goreng', 'unit' => 'kg', 'purchase_price' => 12500, 'selling_price' => 14000, 'stock' => 40, 'min_stock' => 10],
            ['name' => 'Minyak Goreng Sania 2L', 'category' => 'Minyak Goreng', 'unit' => 'botol', 'purchase_price' => 26000, 'selling_price' => 29000, 'stock' => 30, 'min_stock' => 5],

            // Gula
            ['name' => 'Gula Pasir Gulaku 1kg', 'category' => 'Gula', 'unit' => 'bungkus', 'purchase_price' => 14000, 'selling_price' => 16000, 'stock' => 70, 'min_stock' => 10],
            ['name' => 'Gula Merah 250g', 'category' => 'Gula', 'unit' => 'bungkus', 'purchase_price' => 6000, 'selling_price' => 7500, 'stock' => 40, 'min_stock' => 8],
            ['name' => 'Gula Pasir Curah 1kg', 'category' => 'Gula', 'unit' => 'kg', 'purchase_price' => 13000, 'selling_price' => 15000, 'stock' => 50, 'min_stock' => 10],

            // Tepung
            ['name' => 'Tepung Terigu Segitiga Biru 1kg', 'category' => 'Tepung', 'unit' => 'bungkus', 'purchase_price' => 9000, 'selling_price' => 11000, 'stock' => 55, 'min_stock' => 8],
            ['name' => 'Tepung Terigu Cakra Kembar 1kg', 'category' => 'Tepung', 'unit' => 'bungkus', 'purchase_price' => 10000, 'selling_price' => 12000, 'stock' => 40, 'min_stock' => 8],
            ['name' => 'Tepung Beras Rose Brand 500g', 'category' => 'Tepung', 'unit' => 'bungkus', 'purchase_price' => 7000, 'selling_price' => 8500, 'stock' => 30, 'min_stock' => 5],
            ['name' => 'Tepung Maizena Maizenaku 200g', 'category' => 'Tepung', 'unit' => 'bungkus', 'purchase_price' => 5500, 'selling_price' => 7000, 'stock' => 25, 'min_stock' => 5],

            // Mie & Pasta
            ['name' => 'Mie Instan Indomie Goreng', 'category' => 'Mie & Pasta', 'unit' => 'bungkus', 'purchase_price' => 2700, 'selling_price' => 3500, 'stock' => 200, 'min_stock' => 30],
            ['name' => 'Mie Instan Indomie Kuah', 'category' => 'Mie & Pasta', 'unit' => 'bungkus', 'purchase_price' => 2700, 'selling_price' => 3500, 'stock' => 150, 'min_stock' => 30],
            ['name' => 'Mie Sedaap Goreng', 'category' => 'Mie & Pasta', 'unit' => 'bungkus', 'purchase_price' => 2500, 'selling_price' => 3200, 'stock' => 120, 'min_stock' => 20],
            ['name' => 'Mie Sarimi Soto', 'category' => 'Mie & Pasta', 'unit' => 'bungkus', 'purchase_price' => 2000, 'selling_price' => 2700, 'stock' => 100, 'min_stock' => 20],

            // Bumbu Dapur
            ['name' => 'Garam Dapur Refina 250g', 'category' => 'Bumbu Dapur', 'unit' => 'bungkus', 'purchase_price' => 2000, 'selling_price' => 2500, 'stock' => 60, 'min_stock' => 10],
            ['name' => 'Kecap Manis ABC 135ml', 'category' => 'Bumbu Dapur', 'unit' => 'botol', 'purchase_price' => 5000, 'selling_price' => 6500, 'stock' => 50, 'min_stock' => 8],
            ['name' => 'Kecap Manis Bango 220ml', 'category' => 'Bumbu Dapur', 'unit' => 'botol', 'purchase_price' => 8000, 'selling_price' => 10000, 'stock' => 40, 'min_stock' => 8],
            ['name' => 'Saus Sambal ABC 135ml', 'category' => 'Bumbu Dapur', 'unit' => 'botol', 'purchase_price' => 5500, 'selling_price' => 7000, 'stock' => 45, 'min_stock' => 8],
            ['name' => 'Royco Ayam Serbaguna 60g', 'category' => 'Bumbu Dapur', 'unit' => 'sachet', 'purchase_price' => 2500, 'selling_price' => 3500, 'stock' => 80, 'min_stock' => 15],
            ['name' => 'Masako Sapi 10g', 'category' => 'Bumbu Dapur', 'unit' => 'sachet', 'purchase_price' => 500, 'selling_price' => 700, 'stock' => 200, 'min_stock' => 50],
            ['name' => 'Merica Bubuk Lada Putih 25g', 'category' => 'Bumbu Dapur', 'unit' => 'sachet', 'purchase_price' => 3000, 'selling_price' => 4000, 'stock' => 35, 'min_stock' => 8],

            // Minuman
            ['name' => 'Air Mineral Aqua 600ml', 'category' => 'Minuman', 'unit' => 'botol', 'purchase_price' => 2500, 'selling_price' => 3500, 'stock' => 100, 'min_stock' => 20],
            ['name' => 'Air Mineral Aqua 1.5L', 'category' => 'Minuman', 'unit' => 'botol', 'purchase_price' => 4500, 'selling_price' => 6000, 'stock' => 80, 'min_stock' => 15],
            ['name' => 'Teh Sosro 500ml', 'category' => 'Minuman', 'unit' => 'botol', 'purchase_price' => 4000, 'selling_price' => 5500, 'stock' => 60, 'min_stock' => 10],
            ['name' => 'Teh Pucuk Harum 500ml', 'category' => 'Minuman', 'unit' => 'botol', 'purchase_price' => 3500, 'selling_price' => 5000, 'stock' => 70, 'min_stock' => 10],
            ['name' => 'Indomilk Susu Kental 385g', 'category' => 'Minuman', 'unit' => 'kaleng', 'purchase_price' => 10000, 'selling_price' => 12500, 'stock' => 30, 'min_stock' => 5],
            ['name' => 'Susu Bear Brand 189ml', 'category' => 'Minuman', 'unit' => 'kaleng', 'purchase_price' => 8000, 'selling_price' => 10000, 'stock' => 40, 'min_stock' => 8],
            ['name' => 'Kopi Kapal Api Spesial 65g', 'category' => 'Minuman', 'unit' => 'sachet', 'purchase_price' => 4500, 'selling_price' => 6000, 'stock' => 50, 'min_stock' => 10],
            ['name' => 'Good Day Kopi 3in1 25g', 'category' => 'Minuman', 'unit' => 'sachet', 'purchase_price' => 1500, 'selling_price' => 2000, 'stock' => 100, 'min_stock' => 20],

            // Snack & Makanan Ringan
            ['name' => 'Chitato Sapi Panggang 68g', 'category' => 'Snack', 'unit' => 'bungkus', 'purchase_price' => 7500, 'selling_price' => 9500, 'stock' => 40, 'min_stock' => 8],
            ['name' => 'Taro Net Original 65g', 'category' => 'Snack', 'unit' => 'bungkus', 'purchase_price' => 5500, 'selling_price' => 7000, 'stock' => 35, 'min_stock' => 8],
            ['name' => 'Oreo Original 137g', 'category' => 'Snack', 'unit' => 'bungkus', 'purchase_price' => 10000, 'selling_price' => 12500, 'stock' => 30, 'min_stock' => 5],
            ['name' => 'Roti Tawar Sari Roti', 'category' => 'Snack', 'unit' => 'bungkus', 'purchase_price' => 13000, 'selling_price' => 16000, 'stock' => 20, 'min_stock' => 3],

            // Kebutuhan Rumah Tangga
            ['name' => 'Sabun Mandi Lifebuoy 80g', 'category' => 'Kebutuhan RT', 'unit' => 'buah', 'purchase_price' => 3500, 'selling_price' => 5000, 'stock' => 60, 'min_stock' => 10],
            ['name' => 'Sabun Cuci Piring Sunlight 200ml', 'category' => 'Kebutuhan RT', 'unit' => 'botol', 'purchase_price' => 6000, 'selling_price' => 8000, 'stock' => 40, 'min_stock' => 8],
            ['name' => 'Detergen Rinso Cair 800ml', 'category' => 'Kebutuhan RT', 'unit' => 'botol', 'purchase_price' => 18000, 'selling_price' => 22000, 'stock' => 25, 'min_stock' => 5],
            ['name' => 'Detergen Attack Bubuk 900g', 'category' => 'Kebutuhan RT', 'unit' => 'bungkus', 'purchase_price' => 16000, 'selling_price' => 20000, 'stock' => 25, 'min_stock' => 5],
            ['name' => 'Shampoo Pantene 70ml', 'category' => 'Kebutuhan RT', 'unit' => 'sachet', 'purchase_price' => 1500, 'selling_price' => 2000, 'stock' => 80, 'min_stock' => 15],
            ['name' => 'Pasta Gigi Pepsodent 120g', 'category' => 'Kebutuhan RT', 'unit' => 'tube', 'purchase_price' => 8000, 'selling_price' => 10500, 'stock' => 40, 'min_stock' => 8],
            ['name' => 'Tisu Paseo 250 lembar', 'category' => 'Kebutuhan RT', 'unit' => 'bungkus', 'purchase_price' => 8500, 'selling_price' => 11000, 'stock' => 30, 'min_stock' => 5],

            // Rokok
            ['name' => 'Rokok Gudang Garam Merah', 'category' => 'Rokok', 'unit' => 'bungkus', 'purchase_price' => 20000, 'selling_price' => 23000, 'stock' => 50, 'min_stock' => 10],
            ['name' => 'Rokok Sampoerna Mild', 'category' => 'Rokok', 'unit' => 'bungkus', 'purchase_price' => 26000, 'selling_price' => 30000, 'stock' => 40, 'min_stock' => 10],
            ['name' => 'Rokok Marlboro Red', 'category' => 'Rokok', 'unit' => 'bungkus', 'purchase_price' => 30000, 'selling_price' => 35000, 'stock' => 30, 'min_stock' => 5],
            ['name' => 'Rokok Class Mild', 'category' => 'Rokok', 'unit' => 'bungkus', 'purchase_price' => 22000, 'selling_price' => 26000, 'stock' => 35, 'min_stock' => 5],

            // Telur & Protein
            ['name' => 'Telur Ayam Negeri 1kg', 'category' => 'Telur & Protein', 'unit' => 'kg', 'purchase_price' => 25000, 'selling_price' => 28000, 'stock' => 30, 'min_stock' => 5],
            ['name' => 'Sarden ABC Tomat 425g', 'category' => 'Telur & Protein', 'unit' => 'kaleng', 'purchase_price' => 18000, 'selling_price' => 22000, 'stock' => 25, 'min_stock' => 5],
            ['name' => 'Kornet Pronas 198g', 'category' => 'Telur & Protein', 'unit' => 'kaleng', 'purchase_price' => 15000, 'selling_price' => 19000, 'stock' => 20, 'min_stock' => 5],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(['name' => $product['name']], $product);
        }
    }
}
