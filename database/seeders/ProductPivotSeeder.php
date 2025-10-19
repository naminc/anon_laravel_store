<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Color;
use App\Models\Size;

class ProductPivotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $products = Product::all();
        $colors   = Color::pluck('id')->toArray();
        $sizes    = Size::pluck('id')->toArray();

        foreach ($products as $product) {
            $randomColors = collect($colors)->random(rand(2, min(3, count($colors))));
            $product->colors()->syncWithoutDetaching($randomColors);
            $randomSizes = collect($sizes)->random(rand(2, min(3, count($sizes))));
            $product->sizes()->syncWithoutDetaching($randomSizes);
        }
    }
}
