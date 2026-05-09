<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $byCategory = [
            'Electronics' => [
                ['Wireless Noise-Cancelling Headphones', 199.00, 'Studio-grade audio with adaptive noise cancellation and 40-hour battery life.'],
                ['Smart Fitness Watch', 149.50, 'Track workouts, sleep, and heart rate with a vibrant always-on display.'],
                ['4K Action Camera', 249.99, 'Rugged, waterproof, and stabilized 4K video for adventures of every scale.'],
                ['Portable Bluetooth Speaker', 79.00, 'Room-filling sound in a pocket-sized package. IPX7 water resistant.'],
                ['Mechanical Keyboard', 129.00, 'Hot-swappable switches and PBT keycaps for a tactile, lasting feel.'],
                ['Ultrawide 34" Monitor', 549.00, 'Curved 1440p ultrawide for immersive work and play.'],
            ],
            'Clothing' => [
                ['Classic Cotton Tee', 24.00, 'Soft, mid-weight cotton tee. Pre-shrunk and built to layer.'],
                ['Slim-Fit Denim Jacket', 89.00, 'A wardrobe staple with reinforced stitching and a tailored cut.'],
                ['Merino Wool Sweater', 119.00, 'Naturally temperature-regulating merino in a relaxed crew-neck cut.'],
                ['Performance Joggers', 64.00, 'Four-way stretch fabric and zippered pockets for any commute.'],
                ['Linen Button-Up Shirt', 72.00, 'Breathable warm-weather staple in a relaxed silhouette.'],
            ],
            'Home' => [
                ['Aroma Diffuser', 39.00, 'Ultrasonic diffuser with seven LED modes and an 8-hour run time.'],
                ['Ceramic Pour-Over Set', 58.00, 'Hand-glazed ceramic dripper paired with a 600ml carafe.'],
                ['Linen Bedding Set', 189.00, 'Stone-washed European linen, softer with every wash.'],
                ['Modern Floor Lamp', 159.00, 'Adjustable arm and warm dimmable LED for any reading nook.'],
            ],
            'Accessories' => [
                ['Leather Card Wallet', 49.00, 'Hand-finished full-grain leather. Slim, reliable, gets better with age.'],
                ['Canvas Tote Bag', 32.00, 'Heavyweight cotton canvas with reinforced straps and a roomy interior.'],
                ['Polarized Sunglasses', 95.00, 'Acetate frames with UV400 polarized lenses.'],
                ['Stainless Steel Watch', 219.00, 'Minimalist 38mm dial with a sapphire crystal and Swiss movement.'],
                ['Wool Beanie', 28.00, 'Ribbed-knit Merino wool beanie. One size, all winter.'],
            ],
        ];

        $featuredCount = 0;
        foreach ($byCategory as $categoryName => $items) {
            $category = Category::where('name', $categoryName)->first();
            foreach ($items as [$name, $price, $description]) {
                $slug = Str::slug($name);
                Product::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'category_id' => $category->id,
                        'name' => $name,
                        'description' => $description,
                        'price' => $price,
                        'stock' => random_int(8, 60),
                        'image' => 'https://picsum.photos/seed/' . $slug . '/600/600',
                        'is_featured' => $featuredCount++ < 6,
                    ]
                );
            }
        }
    }
}
