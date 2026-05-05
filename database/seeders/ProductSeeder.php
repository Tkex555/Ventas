<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Crear categorías
        $electronics = Category::create([
            'name' => 'Electrónica',
            'slug' => 'electronica',
            'description' => 'Productos electrónicos en general',
            'is_active' => true,
        ]);

        $clothing = Category::create([
            'name' => 'Ropa',
            'slug' => 'ropa',
            'description' => 'Ropa y accesorios',
            'is_active' => true,
        ]);

        $books = Category::create([
            'name' => 'Libros',
            'slug' => 'libros',
            'description' => 'Libros y material de lectura',
            'is_active' => true,
        ]);

        // Crear productos de electrónica
        $laptop = Product::create([
            'category_id' => $electronics->id,
            'name' => 'Laptop HP Pavilion 15',
            'sku' => 'LAP-HP-001',
            'description' => 'Laptop potente para trabajo y entretenimiento con procesador Intel i7',
            'price' => 999.99,
            'cost' => 600.00,
            'stock' => 50,
            'low_stock_alert' => 10,
            'is_active' => true,
        ]);

        ProductImage::create([
            'product_id' => $laptop->id,
            'image_url' => 'https://via.placeholder.com/500?text=Laptop+HP',
            'alt_text' => 'Laptop HP Pavilion 15',
            'is_primary' => true,
        ]);

        $phone = Product::create([
            'category_id' => $electronics->id,
            'name' => 'iPhone 15 Pro',
            'sku' => 'PHN-APP-015',
            'description' => 'Último modelo de iPhone con cámara avanzada y procesador A17',
            'price' => 1299.99,
            'cost' => 800.00,
            'stock' => 100,
            'low_stock_alert' => 20,
            'is_active' => true,
        ]);

        ProductImage::create([
            'product_id' => $phone->id,
            'image_url' => 'https://via.placeholder.com/500?text=iPhone+15',
            'alt_text' => 'iPhone 15 Pro',
            'is_primary' => true,
        ]);

        // Crear productos de ropa
        $shirt = Product::create([
            'category_id' => $clothing->id,
            'name' => 'Camisa Casual Azul',
            'sku' => 'CLT-SHR-001',
            'description' => 'Camisa casual de algodón 100% cómoda para el día a día',
            'price' => 29.99,
            'cost' => 12.00,
            'stock' => 200,
            'low_stock_alert' => 30,
            'is_active' => true,
        ]);

        ProductImage::create([
            'product_id' => $shirt->id,
            'image_url' => 'https://via.placeholder.com/500?text=Camisa+Azul',
            'alt_text' => 'Camisa Casual Azul',
            'is_primary' => true,
        ]);

        $pants = Product::create([
            'category_id' => $clothing->id,
            'name' => 'Pantalón Vaquero Negro',
            'sku' => 'CLT-PNT-001',
            'description' => 'Pantalón vaquero clásico negro con ajuste perfecto',
            'price' => 49.99,
            'cost' => 20.00,
            'stock' => 150,
            'low_stock_alert' => 25,
            'is_active' => true,
        ]);

        ProductImage::create([
            'product_id' => $pants->id,
            'image_url' => 'https://via.placeholder.com/500?text=Pantalon+Negro',
            'alt_text' => 'Pantalón Vaquero Negro',
            'is_primary' => true,
        ]);

        // Crear productos de libros
        $book1 = Product::create([
            'category_id' => $books->id,
            'name' => 'Clean Code',
            'sku' => 'BK-CC-001',
            'description' => 'Guía esencial para escribir código limpio y mantenible',
            'price' => 39.99,
            'cost' => 15.00,
            'stock' => 75,
            'low_stock_alert' => 15,
            'is_active' => true,
        ]);

        ProductImage::create([
            'product_id' => $book1->id,
            'image_url' => 'https://via.placeholder.com/500?text=Clean+Code',
            'alt_text' => 'Clean Code',
            'is_primary' => true,
        ]);

        $book2 = Product::create([
            'category_id' => $books->id,
            'name' => 'Design Patterns',
            'sku' => 'BK-DP-001',
            'description' => 'Patrones de diseño para software orientado a objetos',
            'price' => 44.99,
            'cost' => 18.00,
            'stock' => 60,
            'low_stock_alert' => 12,
            'is_active' => true,
        ]);

        ProductImage::create([
            'product_id' => $book2->id,
            'image_url' => 'https://via.placeholder.com/500?text=Design+Patterns',
            'alt_text' => 'Design Patterns',
            'is_primary' => true,
        ]);
    }
}
