<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        for ($i = 0; $i < 4; $i++) {
            DB::table("products")->insert([
                "stock" => rand(5, 20),
                "cost" => rand(500,2000),
                "created_at" => now(),
                "updated_at"=> now(),
            ]);
        }
    }
}
