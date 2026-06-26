<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'store_name'    => 'Warung Sembako Ahmad',
            'store_address' => 'Jl. Tengsaw, Tarikolot, Kec. Citeureup, Kab. Bogor, Jawa Barat 16810',
            'store_phone'   => '0812-3456-7890',
            'store_owner'   => 'Ahmad Kandias',
            'store_note'    => 'Terima kasih telah berbelanja!',
        ];

        foreach ($defaults as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
