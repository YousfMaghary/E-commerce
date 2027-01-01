<?php

namespace Database\Seeders;

use App\Models\Admin\Category;
use App\Models\Admin\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Demo catalogue data so the Filament dashboard, tables and screenshots
 * have realistic content. Safe to run more than once.
 */
class DemoStoreSeeder extends Seeder
{
    public function run(): void
    {
        $catalogue = [
            'Electronics' => [
                ['Wireless Headphones', 45, 79.99, 'Bluetooth over-ear headphones with noise cancellation and 30-hour battery life.'],
                ['Smart Watch Series 5', 8, 199.00, 'Fitness and health tracking smart watch with heart-rate monitoring.'],
                ['USB-C Fast Charger', 120, 24.50, '65W fast charger compatible with phones, tablets and laptops.'],
            ],
            'Clothing' => [
                ['Cotton T-Shirt', 200, 19.99, 'Plain cotton t-shirt available in several colours and sizes.'],
                ['Denim Jacket', 15, 59.95, 'Classic blue denim jacket with button closure.'],
            ],
            'Home & Kitchen' => [
                ['Stainless Steel Bottle', 60, 14.99, 'Insulated 750ml bottle that keeps drinks cold for 24 hours.'],
                ['Ceramic Dinner Set', 4, 89.00, '16-piece ceramic dinner set for four people.'],
            ],
            'Sports' => [
                ['Yoga Mat Pro', 35, 34.99, 'Non-slip 6mm yoga mat with carrying strap.'],
                ['Adjustable Dumbbell', 6, 129.99, 'Space-saving adjustable dumbbell from 2.5kg to 24kg.'],
            ],
        ];

        foreach ($catalogue as $categoryName => $products) {
            $category = Category::query()->firstOrCreate(['name' => $categoryName]);

            foreach ($products as [$name, $quantity, $price, $description]) {
                Product::query()->updateOrCreate(
                    ['name' => $name],
                    [
                        'category_id' => $category->id,
                        'quantity' => $quantity,
                        'price' => $price,
                        'description' => $description,
                        'image' => $this->placeholderImage($name),
                    ]
                );
            }
        }
    }

    /**
     * Write a simple SVG placeholder image to the public disk and
     * return its path, so product images render without external assets.
     */
    private function placeholderImage(string $productName): string
    {
        $slug = Str::slug($productName);
        $path = "products/demo-{$slug}.svg";
        $initial = Str::upper(Str::substr($productName, 0, 1));
        $colours = ['#f59e0b', '#0ea5e9', '#10b981', '#8b5cf6', '#ef4444', '#14b8a6'];
        $colour = $colours[abs(crc32($slug)) % count($colours)];

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="600" height="600" viewBox="0 0 600 600">
  <rect width="600" height="600" fill="{$colour}"/>
  <text x="50%" y="54%" font-family="Arial, sans-serif" font-size="260" font-weight="bold" fill="#ffffff" text-anchor="middle">{$initial}</text>
</svg>
SVG;

        Storage::disk('public')->put($path, $svg);

        return $path;
    }
}
