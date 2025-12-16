<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run()
    {
        DB::table('products')->insert([
            ['id' => 'mie_a',   'name' => 'Mie Instan - A',              'price' => 3200,  'created_at' => now(), 'updated_at' => now()],
            ['id' => 'mie_b',   'name' => 'Mie Instan - B',              'price' => 3000,  'created_at' => now(), 'updated_at' => now()],
            ['id' => 'beras_a', 'name' => 'Beras Medium 1kg',            'price' => 17000, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 'beras_b', 'name' => 'Beras Premium 1kg',           'price' => 19500, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 'telur_a', 'name' => 'Telur Ayam 1 lusin',          'price' => 36000, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 'telur_b', 'name' => 'Telur Kampung 1 lusin',       'price' => 54000, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 'gula_a',  'name' => 'Gula 1kg',                    'price' => 17000, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 'gula_b',  'name' => 'Gula Premium 1kg',            'price' => 18500, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 'ayam_a',  'name' => 'Daging Ayam 1kg',             'price' => 39000, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 'ayam_b',  'name' => 'Daging Ayam Fillet 1kg',      'price' => 46000, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 'sapi_a',  'name' => 'Daging Sapi 0.25kg',          'price' => 30000, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 'sapi_b',  'name' => 'Daging Sapi Premium 0.25kg',  'price' => 36000, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
