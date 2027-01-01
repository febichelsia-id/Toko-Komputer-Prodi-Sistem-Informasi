<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomePageController extends Controller
{
    /**
     * Menampilkan Halaman Utama (Homepage)
     */
    public function index()
    {
        $categories = [
            ['name' => 'Laptop', 'slug' => 'laptop', 'desc' => 'Ultrabook, Workstation & Gaming', 'count' => 48, 'icon' => 'laptop'],
            ['name' => 'Komputer Desktop', 'slug' => 'komputer-desktop', 'desc' => 'PC Build, All-in-One & Server', 'count' => 32, 'icon' => 'desktop'],
            ['name' => 'Monitor', 'slug' => 'monitor', 'desc' => 'IPS High-Refresh & 4K Productivity', 'count' => 25, 'icon' => 'tv'],
            ['name' => 'Keyboard', 'slug' => 'keyboard', 'desc' => 'Mechanical Custom & Ergonomic', 'count' => 40, 'icon' => 'keyboard'],
            ['name' => 'Mouse', 'slug' => 'mouse', 'desc' => 'Wireless Ergonomic & High Precision', 'count' => 35, 'icon' => 'mouse'],
            ['name' => 'Accessories', 'slug' => 'accessories', 'desc' => 'Hub, Dongle, Webcams & Stands', 'count' => 64, 'icon' => 'cpu'],
        ];

        $featuredProducts = [
            [
                'title' => 'Lenovo ThinkPad E14 Gen 5 (Intel Core i7-1355U / 16GB / 512GB SSD)',
                'badge' => 'Best Seller SI',
                'badge_color' => 'blue',
                'discount' => 'Diskon 9%',
                'category' => 'LAPTOP AKADEMIK',
                'rating' => 4.9,
                'reviews' => 128,
                'specs' => ['14" FHD IPS', '16GB DDR4', 'Windows 11 Pro'],
                'price_original' => 15999000,
                'price' => 14499000,
                'image' => 'https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=600&auto=format&fit=crop&q=80'
            ],
            [
                'title' => 'Custom PC Rakitan SI Workstation (Ryzen 7 5700X / RTX 4060 / 32GB RAM)',
                'badge' => 'Rekomendasi Skripsi',
                'badge_color' => 'indigo',
                'discount' => 'Free Setup',
                'category' => 'KOMPUTER DESKTOP',
                'rating' => 4.8,
                'reviews' => 85,
                'specs' => ['RTX 4060 8GB', '1TB NVMe Gen4', '650W Bronze'],
                'price_original' => null,
                'price' => 17850000,
                'image' => 'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?w=600&auto=format&fit=crop&q=80'
            ],
            [
                'title' => 'LG UltraFine 27UP850 4K UHD IPS Monitor 27 Inch (USB-C 90W PD)',
                'badge' => 'Official Warranty',
                'badge_color' => 'cyan',
                'discount' => 'IPS 4K HDR',
                'category' => 'MONITOR & DISPLAY',
                'rating' => 4.9,
                'reviews' => 64,
                'specs' => ['3840 x 2160', 'DCI-P3 95%', 'USB-C Power'],
                'price_original' => null,
                'price' => 6899000,
                'image' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=600&auto=format&fit=crop&q=80'
            ],
            [
                'title' => 'Keychron K2 Pro Wireless Custom Mechanical Keyboard RGB',
                'badge' => 'Diskon Mahasiswa',
                'badge_color' => 'blue',
                'discount' => 'Hemat 11%',
                'category' => 'KEYBOARD CUSTOM',
                'rating' => 5.0,
                'reviews' => 210,
                'specs' => ['Hot-swappable', 'QMK/VIA', 'Bluetooth 5.1'],
                'price_original' => 1850000,
                'price' => 1650000,
                'image' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=600&auto=format&fit=crop&q=80'
            ],
            [
                'title' => 'Logitech MX Master 3S Wireless Performance Mouse Dark Gray',
                'badge' => 'Ergonomic Choice',
                'badge_color' => 'emerald',
                'discount' => 'Quiet Clicks',
                'category' => 'MOUSE PRODUKTIVITAS',
                'rating' => 4.9,
                'reviews' => 340,
                'specs' => ['8K DPI Sensor', 'MagSpeed Wheel', '70 Hari Battery'],
                'price_original' => null,
                'price' => 1549000,
                'image' => 'https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?w=600&auto=format&fit=crop&q=80'
            ],
            [
                'title' => 'Baseus Metal Gleam 8-in-1 Multifunctional USB-C Hub 100W',
                'badge' => 'Best Value',
                'badge_color' => 'amber',
                'discount' => 'Power Delivery',
                'category' => 'AKSESORIS & HUB',
                'rating' => 4.7,
                'reviews' => 189,
                'specs' => ['100W PD Pass', '4K@60Hz HDMI', 'Gigabit RJ45'],
                'price_original' => null,
                'price' => 489000,
                'image' => 'https://images.unsplash.com/photo-1625842268584-8f3296236761?w=600&auto=format&fit=crop&q=80'
            ]
        ];

        return view('homepage', compact('categories', 'featuredProducts'));
    }

    /**
     * Menampilkan Halaman Katalog & Filter Kategori
     */
    public function kategori(Request $request)
    {
        $selectedCategory = $request->query('category', 'all');
        $sort = $request->query('sort', 'relevant');

        $categories = [
            ['name' => 'Laptop', 'slug' => 'laptop', 'count' => 48],
            ['name' => 'Komputer Desktop', 'slug' => 'desktop', 'count' => 32],
            ['name' => 'Monitor', 'slug' => 'monitor', 'count' => 25],
            ['name' => 'Keyboard', 'slug' => 'keyboard', 'count' => 40],
            ['name' => 'Mouse', 'slug' => 'mouse', 'count' => 35],
            ['name' => 'Aksesoris', 'slug' => 'aksesoris', 'count' => 64],
        ];

        $brands = [
            ['name' => 'Lenovo', 'checked' => true],
            ['name' => 'ASUS ROG', 'checked' => true],
            ['name' => 'Apple', 'checked' => false],
            ['name' => 'Logitech', 'checked' => true],
            ['name' => 'Keychron', 'checked' => false],
            ['name' => 'LG', 'checked' => false],
            ['name' => 'Dell', 'checked' => false],
            ['name' => 'Baseus', 'checked' => false],
        ];

        $products = [
            [
                'id' => 1,
                'title' => 'ASUS ROG Zephyrus G14 (Ryzen 9 / RTX 4060 / 16GB / 1TB SSD)',
                'badge' => 'Flagship',
                'category_label' => 'Laptop',
                'rating' => 4.9,
                'reviews' => 42,
                'warranty' => 'Garansi 2 Thn',
                'specs' => ['Ryzen 9 7940HS', 'RTX 4060'],
                'price_original' => 28500000,
                'price' => 26999000,
                'image' => 'https://images.unsplash.com/photo-1593642632823-8f785ba67e45?w=600&auto=format&fit=crop&q=80'
            ],
            [
                'id' => 2,
                'title' => 'Lenovo IdeaPad Slim 5 (Intel Core i5-13500H / 16GB / 512GB)',
                'badge' => 'Best for Coding',
                'category_label' => 'Laptop',
                'rating' => 4.8,
                'reviews' => 89,
                'warranty' => 'Ready Lab',
                'specs' => ['i5 13th Gen', '16GB LPDDR5'],
                'price_original' => 12199000,
                'price' => 11299000,
                'image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=600&auto=format&fit=crop&q=80'
            ],
            [
                'id' => 3,
                'title' => 'SI PC Desktop Creator Edition (Core i7-13700F / RTX 4070 / 32GB)',
                'badge' => 'Workstation SI',
                'category_label' => 'Desktop',
                'rating' => 4.9,
                'reviews' => 31,
                'warranty' => 'Garansi 3 Thn',
                'specs' => ['RTX 4070 12GB', '32GB RAM'],
                'price_original' => 24900000,
                'price' => 23500000,
                'image' => 'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?w=600&auto=format&fit=crop&q=80'
            ],
            [
                'id' => 4,
                'title' => 'Dell Inspiron 24 All-in-One Desktop (Core i5 / 16GB / 512GB)',
                'badge' => 'Office & Lab',
                'category_label' => 'Desktop',
                'rating' => 4.7,
                'reviews' => 24,
                'warranty' => 'All-in-One',
                'specs' => ['23.8" FHD IPS', '16GB RAM'],
                'price_original' => 14500000,
                'price' => 13799000,
                'image' => 'https://images.unsplash.com/photo-1547082299-de196ea013d6?w=600&auto=format&fit=crop&q=80'
            ],
            [
                'id' => 5,
                'title' => 'ASUS ProArt Display PA278CV 27 Inch WQHD 100% sRGB Calman',
                'badge' => 'Design & UI/UX',
                'category_label' => 'Monitor',
                'rating' => 4.9,
                'reviews' => 53,
                'warranty' => '100% sRGB',
                'specs' => ['WQHD 2560x1440', 'Calman Verified'],
                'price_original' => 6150000,
                'price' => 5750000,
                'image' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=600&auto=format&fit=crop&q=80'
            ],
            [
                'id' => 6,
                'title' => 'Xiaomi Gaming Monitor G27i 165Hz Fast IPS 1ms FreeSync',
                'badge' => 'Best Value',
                'category_label' => 'Monitor',
                'rating' => 4.8,
                'reviews' => 112,
                'warranty' => '165Hz Fast IPS',
                'specs' => ['165Hz Refresh', 'FreeSync'],
                'price_original' => 2499000,
                'price' => 2199000,
                'image' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?w=600&auto=format&fit=crop&q=80'
            ]
        ];

        return view('kategori', compact('categories', 'brands', 'products', 'selectedCategory'));
    }
}