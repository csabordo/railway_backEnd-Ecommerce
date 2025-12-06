<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProductSeeder extends Seeder
{
    
    public function run()
    {
        $faker = \Faker\Factory::create();

        $products = [];

        // Image filenames (MODIFIED: Now includes the path)
        $imageUrls = [
            '/storage/products/canon-camera.jpg',
            '/storage/products/dji-drone.jpg',
            '/storage/products/ipad-pro.jpg',
            '/storage/products/iphone-15-pro.jpg',
            '/storage/products/iphone-17-pro-max.jpg',
            '/storage/products/laptop.jpg',
            '/storage/products/logitech-keyboard.jpg',
            '/storage/products/logitech-mouse.jpg',
            '/storage/products/macbook-pro.jpg',
            '/storage/products/ps5.jpg',
            '/storage/products/samsung-monitor.jpg',
            '/storage/products/sony-headphones.jpg',
        ];

        Schema::disableForeignKeyConstraints();
        DB::table('products')->truncate();
        Schema::enableForeignKeyConstraints();

        // Generate 3x products for each unique image
        $total = count($imageUrls) * 3;

        for ($i = 0; $i < $total; $i++) {
            $imageIndex = $i % count($imageUrls);
            $imageFileWithPath = $imageUrls[$imageIndex]; // Contains the full path

            // Extract the filename without the path for the getProductDetails helper function
            $baseImageFile = basename($imageFileWithPath);
            
            $productData = $this->getProductDetails($baseImageFile, $faker);

            $products[] = [
                'name' => $productData['name'],
                'description' => $productData['description'],
                'price' => number_format($productData['price'], 2, '.', ''),

                // UPDATED: Use the full path from the $imageUrls array
                'image' => $imageFileWithPath,

                'inStock' => $faker->boolean(80),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('products')->insert($products);
    }
    /**
     * Helper to generate product details based on filename (baseImageFile).
     */
    private function getProductDetails(string $imageFile, $faker): array
    {
        $pick = function (array $arr) {
            return $arr[array_rand($arr)];
        };

        $details = [];

        if (str_contains($imageFile, 'canon-camera')) {
            $modelNum = $pick(['R5', 'R6 II', 'EOS 250D']);
            $details['name'] = 'Canon EOS ' . $modelNum . ' Mirrorless Camera';
            $details['price'] = $this->randFloat(1800, 3500);
            $details['description'] = 'Capture breathtaking stills and cinematic 4K video with this advanced full-frame mirrorless camera.';

        } elseif (str_contains($imageFile, 'dji-drone')) {
            $model = $pick(['Mini 3 Pro', 'Mini 4 Pro', 'Mavic Air 3']);
            $details['name'] = 'DJI ' . $model . ' Drone';
            $details['price'] = $this->randFloat(650, 1100);
            $details['description'] = 'An ultralight, foldable drone with tri-directional obstacle sensing and 4K video.';

        } elseif (str_contains($imageFile, 'ipad-pro')) {
            $size = $pick(['11', '12.9']);
            $mChip = $pick(['1', '2', '3']);
            $details['name'] = 'Apple iPad Pro ' . $size . '" M' . $mChip . ' Chip';
            $details['price'] = $this->randFloat(799, 1599);
            $details['description'] = 'A powerful tablet with a stunning display and M-series performance.';

        } elseif (str_contains($imageFile, 'iphone-15-pro') || str_contains($imageFile, 'iphone-17-pro-max')) {
            $model = str_contains($imageFile, '17') ? ' iPhone 17 Pro Max' : ' iPhone 15 Pro';
            $capacity = $pick(['256GB', '512GB', '1TB']);
            $details['name'] = 'Apple' . $model . ' ' . $capacity;
            $details['price'] = $this->randFloat(999, 1699);
            $details['description'] = 'Next-generation iPhone with excellent battery life and a powerful camera system.';

        } elseif (str_contains($imageFile, 'macbook-pro')) {
            $mChip = $pick(['2', '3']);
            $details['name'] = 'Apple MacBook Pro 16" M' . $mChip . ' Max';
            $details['price'] = $this->randFloat(2499, 4299);
            $details['description'] = 'A performance machine for professionals with exceptional speed and battery life.';

        } elseif (str_contains($imageFile, 'laptop')) {
            $ver = $pick(['Surface Laptop 6', 'Dell XPS 13', 'HP Spectre x360']);
            $details['name'] = $ver . ' Ultrabook';
            $details['price'] = $this->randFloat(899, 1999);
            $details['description'] = 'Sleek, fast, and quiet with a vibrant touchscreen display.';

        } elseif (str_contains($imageFile, 'logitech-keyboard')) {
            $ver = $pick(['MX Keys S', 'G Pro X']);
            $details['name'] = 'Logitech ' . $ver . ' Wireless Keyboard';
            $details['price'] = $this->randFloat(99.99, 199.99);
            $details['description'] = 'Premium wireless keyboard designed for productivity or gaming.';

        } elseif (str_contains($imageFile, 'logitech-mouse')) {
            $ver = $pick(['MX Master 3S', 'G502 HERO']);
            $details['name'] = 'Logitech ' . $ver . ' Mouse';
            $details['price'] = $this->randFloat(79.99, 149.99);
            $details['description'] = 'High-performance mouse with customizable weights and a precise sensor.';

        } elseif (str_contains($imageFile, 'ps5')) {
            $model = $pick(['Disc Edition', 'Slim Digital']);
            $details['name'] = 'Sony PlayStation 5 ' . $model;
            $details['price'] = $this->randFloat(450, 600);
            $details['description'] = 'Experience lightning-fast loading with an ultra-high speed SSD and deep immersion technology.';

        } elseif (str_contains($imageFile, 'samsung-monitor')) {
            $details['name'] = 'Samsung Odyssey G7 Gaming Monitor';
            $details['price'] = $this->randFloat(350, 750);
            $details['description'] = 'A high-refresh-rate curved monitor designed for competitive gaming.';

        } elseif (str_contains($imageFile, 'sony-headphones')) {
            $details['name'] = 'Sony WH-1000XM' . mt_rand(4, 5) . ' Noise Cancelling Headphones';
            $details['price'] = $this->randFloat(250, 400);
            $details['description'] = 'Industry-leading noise cancellation with exceptional sound quality.';

        } else {
            $details['name'] = $pick(['Nexus', 'Quantum', 'Apex']) . ' ' . $faker->word;
            $details['price'] = $this->randFloat(10, 500);
            $details['description'] = $faker->paragraph(2);
        }

        return $details;
    }
    /**
     * Return a random float between $min and $max with 2 decimal places.
     */
    private function randFloat(float $min, float $max): float
    {
        $minCents = (int) round($min * 100);
        $maxCents = (int) round($max * 100);

        return mt_rand($minCents, $maxCents) / 100;
    }
}