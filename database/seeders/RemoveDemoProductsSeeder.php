<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;

class RemoveDemoProductsSeeder extends Seeder
{
    public function run(): void
    {
        $demoSkus = [
            'LAP-HP-001',
            'PHN-APP-015',
            'CLT-SHR-001',
            'CLT-PNT-001',
            'BK-CC-001',
            'BK-DP-001',
        ];

        $demoProductIds = Product::whereIn('sku', $demoSkus)->pluck('id');

        ProductImage::whereIn('product_id', $demoProductIds)->delete();
        Product::whereIn('id', $demoProductIds)->delete();

        Category::whereIn('slug', ['electronica', 'ropa', 'libros'])
            ->whereDoesntHave('products')
            ->delete();
    }
}

