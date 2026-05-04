<?php

namespace Database\Seeders;

use App\Models\ItemAttribute;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductAttributeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $products = Product::with('itemAttributes')->get();
        foreach ($products as $product) {
            ItemAttribute::factory(10)->create(
                [
                    'product_id' => $product->id ?? null,
                    'attribute_id' => $product?->itemAttributes?->id ?? null
                ]
            );
        }

    }
}
