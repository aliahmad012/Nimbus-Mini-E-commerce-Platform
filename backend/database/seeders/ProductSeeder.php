<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name'        => 'Aurora Wireless Headphones',
                'description' => 'Studio-grade 40mm drivers, 48-hour battery life, active noise cancellation, and crystal-clear voice mic. Perfect for deep-focus sessions and long flights.',
                'price_cents' => 19900,
                'category'    => 'Audio',
                'stock'       => 24,
                'image_url'   => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800&q=80',
            ],
            [
                'name'        => 'Nimbus Mechanical Keyboard',
                'description' => '75% layout, hot-swappable switches, PBT keycaps, RGB per-key lighting and a satisfying tactile feedback that makes typing feel like flying.',
                'price_cents' => 14900,
                'category'    => 'Peripherals',
                'stock'       => 18,
                'image_url'   => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=800&q=80',
            ],
            [
                'name'        => 'Vector Ergonomic Mouse',
                'description' => 'Sculpted to fit your hand. Ultra-precise 26K DPI sensor, 70-hour battery, silent clicks, and customizable side buttons for power users.',
                'price_cents' => 7900,
                'category'    => 'Peripherals',
                'stock'       => 35,
                'image_url'   => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=800&q=80',
            ],
            [
                'name'        => 'Cascade 4K Monitor',
                'description' => '27-inch IPS panel, 144Hz refresh, factory-calibrated colors, and a stunningly thin bezel. Built for designers, devs, and anyone who lives in code or pixels.',
                'price_cents' => 49900,
                'category'    => 'Displays',
                'stock'       => 9,
                'image_url'   => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=800&q=80',
            ],
            [
                'name'        => 'Pulse Smart Watch',
                'description' => 'Always-on AMOLED display, 7-day battery, dual-band GPS, and 100+ workout modes. Tracks every heartbeat — sleeps included.',
                'price_cents' => 24900,
                'category'    => 'Wearables',
                'stock'       => 41,
                'image_url'   => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&q=80',
            ],
            [
                'name'        => 'Flux Portable SSD 1TB',
                'description' => 'USB 3.2 Gen 2 — up to 1050 MB/s read speeds. Rugged, pocket-sized, and faster than most internal drives. Project files travel light now.',
                'price_cents' => 12900,
                'category'    => 'Storage',
                'stock'       => 28,
                'image_url'   => 'https://images.unsplash.com/photo-1531492746076-161ca9bcad58?w=800&q=80',
            ],
            [
                'name'        => 'Atlas Backpack',
                'description' => 'Weatherproof recycled fabric, padded laptop sleeve up to 16", anti-theft zippers, and 28L of thoughtfully-organized space. Goes everywhere you go.',
                'price_cents' => 11900,
                'category'    => 'Accessories',
                'stock'       => 52,
                'image_url'   => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=800&q=80',
            ],
            [
                'name'        => 'Ember Desk Lamp',
                'description' => 'Warm-to-cool tunable LED, touch dimming, USB-C charging port at the base. Designed in matte aluminum — looks as good off as it does on.',
                'price_cents' => 8900,
                'category'    => 'Accessories',
                'stock'       => 31,
                'image_url'   => 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=800&q=80',
            ],
        ];

        foreach ($products as $p) {
            Product::updateOrCreate(
                ['slug' => Str::slug($p['name'])],
                array_merge($p, [
                    'slug'      => Str::slug($p['name']),
                    'currency'  => 'usd',
                    'is_active' => true,
                ])
            );
        }
    }
}
