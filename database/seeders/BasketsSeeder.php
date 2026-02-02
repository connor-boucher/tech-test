<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Product;

class BasketsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $product = Product::First();
        DB::table("baskets")->insert([
            "user_id" => null,
            "product_id" => $product['id'],
            "quantity" => 5,
            "created_at" => now(),
            "updated_at"=> now(),
        ]);
    }
}
