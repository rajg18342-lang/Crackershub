<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('products')->insert([
            ['product_name' => 'Lakshmi Vedi', 'category' => 'Crackers', 'price' => 100.00],
            ['product_name' => 'Flower Pots', 'category' => 'Fountains', 'price' => 250.00],
            ['product_name' => 'Ground Chakkar', 'category' => 'Spinners', 'price' => 150.00],
        ]);
    }
}
