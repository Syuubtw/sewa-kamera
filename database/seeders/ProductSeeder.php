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
        $mirrorless = Category::where('slug', 'kamera-mirrorless')->first();
        $cinema = Category::where('slug', 'cinema-video')->first();
        $lens = Category::where('slug', 'lensa-optik')->first();
        $drone = Category::where('slug', 'drone-action-cam')->first();
        $lighting = Category::where('slug', 'lighting-audio')->first();

        $products = [
            [
                'category_id' => $mirrorless?->id,
                'name' => 'Sony Alpha A7 IV',
                'slug' => 'sony-alpha-a7-iv',
                'brand' => 'Sony',
                'model_series' => 'Alpha Full-Frame',
                'image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=800&q=80',
                'daily_price' => 350000,
                'deposit_price' => 500000,
                'stock' => 4,
                'status' => 'available',
                'sensor' => '33 MP Full-Frame Exmor R BSI CMOS',
                'video_resolution' => '4K 60p 10-Bit 4:2:2 & S-Cinetone',
                'mount' => 'Sony E-Mount',
                'description' => 'Kamera hybrid paling serbaguna dari Sony. Sangat cocok untuk wedding, pre-wedding, event komersial, hingga dokumenter cinematic.',
                'includes' => ['2x Baterai Sony NP-FZ100 Original', 'Dual Slot Charger USB-C', 'SanDisk Extreme Pro SDXC 128GB (200MB/s)', 'Strap Kamera Sony', 'Padded Camera Bag'],
                'is_featured' => true,
                'rating' => 4.9,
            ],
            [
                'category_id' => $mirrorless?->id,
                'name' => 'Canon EOS R6 Mark II',
                'slug' => 'canon-eos-r6-mark-ii',
                'brand' => 'Canon',
                'model_series' => 'EOS R Mirrorless',
                'image' => 'https://images.unsplash.com/photo-1502920917128-1aa500764cbd?auto=format&fit=crop&w=800&q=80',
                'daily_price' => 380000,
                'deposit_price' => 500000,
                'stock' => 3,
                'status' => 'available',
                'sensor' => '24.2 MP Full-Frame CMOS Sensor',
                'video_resolution' => '6K Oversampled 4K 60p 10-Bit Canon Log 3',
                'mount' => 'Canon RF-Mount',
                'description' => 'Kecepatan pemotretan beruntun luar biasa hingga 40 fps dan autofocus Dual Pixel CMOS AF II berbasis AI yang sangat cepat dan akurat.',
                'includes' => ['2x Baterai Canon LP-E6NH', 'Original Charger Canon', 'SDXC 128GB V60 Extreme Pro', 'Canon Padded Bag', 'Neckstrap'],
                'is_featured' => true,
                'rating' => 5.0,
            ],
            [
                'category_id' => $mirrorless?->id,
                'name' => 'Fujifilm X-T5 Silver Edition',
                'slug' => 'fujifilm-x-t5-silver',
                'brand' => 'Fujifilm',
                'model_series' => 'X-Series',
                'image' => 'https://images.unsplash.com/photo-1512790182412-b19e6d62bc39?auto=format&fit=crop&w=800&q=80',
                'daily_price' => 290000,
                'deposit_price' => 400000,
                'stock' => 3,
                'status' => 'available',
                'sensor' => '40.2 MP X-Trans CMOS 5 HR Sensor',
                'video_resolution' => '6.2K 30p 4:2:2 10-Bit Internal',
                'mount' => 'Fujifilm X-Mount',
                'description' => 'Desain retro elegan dengan dial fisik manual dan 19 Film Simulation legendaris Fujifilm (Classic Chrome, Nostalgic Neg, dll).',
                'includes' => ['2x Baterai NP-W235', 'Dual Charger', 'SanDisk 128GB Extreme', 'Vintage Leather Strap', 'Compact Shoulder Bag'],
                'is_featured' => true,
                'rating' => 4.8,
            ],
            [
                'category_id' => $cinema?->id,
                'name' => 'Sony FX3 Cinema Line',
                'slug' => 'sony-fx3-cinema-line',
                'brand' => 'Sony',
                'model_series' => 'Cinema Line',
                'image' => 'https://images.unsplash.com/photo-1589872307379-0ffdf9829123?auto=format&fit=crop&w=800&q=80',
                'daily_price' => 650000,
                'deposit_price' => 1000000,
                'stock' => 2,
                'status' => 'available',
                'sensor' => '12.1 MP Full-Frame Exmor R CMOS BSI',
                'video_resolution' => 'UHD 4K hingga 120p / 16-Bit RAW Output',
                'mount' => 'Sony E-Mount',
                'description' => 'Kamera bioskop ringkas dengan kipas pendingin internal untuk rekaman tanpa batas waktu, XLR Audio Handle Top unit, dan ISO ganda 800/12800.',
                'includes' => ['XLR Audio Top Handle Unit', '3x Baterai Sony NP-FZ100', 'CFexpress Type A 160GB Card + Reader', 'Tilta Full Cage', 'Hardcase Anti-Benturan'],
                'is_featured' => true,
                'rating' => 5.0,
            ],
            [
                'category_id' => $cinema?->id,
                'name' => 'Blackmagic Pocket Cinema 6K Pro',
                'slug' => 'blackmagic-pocket-6k-pro',
                'brand' => 'Blackmagic',
                'model_series' => 'Pocket Cinema',
                'image' => 'https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?auto=format&fit=crop&w=800&q=80',
                'daily_price' => 550000,
                'deposit_price' => 800000,
                'stock' => 2,
                'status' => 'available',
                'sensor' => 'Super 35 HDR Sensor (6144 x 3456)',
                'video_resolution' => '6K 50p Blackmagic RAW & ProRes',
                'mount' => 'Canon EF-Mount',
                'description' => 'Dilengkapi Built-in motorized ND filters (2, 4, 6 stops), layar sentuh 1500 nit tiltable, dan dual native ISO hingga 25.600.',
                'includes' => ['SmallRig Full Cage Kit', '3x Baterai NP-F570', 'Samsung T7 Shield SSD 1TB + Holder', 'Power Adapter AC', 'Pelican Waterproof Case'],
                'is_featured' => false,
                'rating' => 4.9,
            ],
            [
                'category_id' => $lens?->id,
                'name' => 'Sony FE 24-70mm f/2.8 GM II',
                'slug' => 'sony-fe-24-70mm-f28-gm-ii',
                'brand' => 'Sony',
                'model_series' => 'G Master',
                'image' => 'https://images.unsplash.com/photo-1617005082133-548c4dd27f35?auto=format&fit=crop&w=800&q=80',
                'daily_price' => 220000,
                'deposit_price' => 300000,
                'stock' => 5,
                'status' => 'available',
                'sensor' => 'Full-Frame Compatible',
                'video_resolution' => 'Linear Response MF & De-clicked Aperture',
                'mount' => 'Sony E-Mount',
                'description' => 'Lensa zoom standard terringan dan tertajam di kelasnya. Bokeh memukau, autofokus 4 motor XD Linear super senyap.',
                'includes' => ['Lens Hood ALC-SH168', 'Front & Rear Caps', 'UV Filter Hoya HD 82mm', 'Pouch Protective'],
                'is_featured' => true,
                'rating' => 5.0,
            ],
            [
                'category_id' => $drone?->id,
                'name' => 'DJI Mini 4 Pro Fly More Plus Combo',
                'slug' => 'dji-mini-4-pro-fly-more-plus',
                'brand' => 'DJI',
                'model_series' => 'Mini Pro',
                'image' => 'https://images.unsplash.com/photo-1527977966376-1c8408f9f108?auto=format&fit=crop&w=800&q=80',
                'daily_price' => 280000,
                'deposit_price' => 500000,
                'stock' => 2,
                'status' => 'available',
                'sensor' => '1/1.3-inch CMOS 48 MP',
                'video_resolution' => '4K 60p HDR True Vertical Shooting',
                'mount' => 'Integrated 3-Axis Gimbal',
                'description' => 'Drone sub-249g dengan sensor rintangan omnidirectional, transmisi video FHD 20km (DJI O4), dan pengambilan vertikal sejati untuk reels/TikTok.',
                'includes' => ['Remote DJI RC 2 dengan Layar Terang', '3x Intelligent Flight Battery Plus', 'Two-Way Charging Hub', 'Set ND Filters (ND16/64/256)', 'Tas Selempang DJI'],
                'is_featured' => true,
                'rating' => 4.9,
            ],
            [
                'category_id' => $lighting?->id,
                'name' => 'Rode Wireless PRO Dual Kit',
                'slug' => 'rode-wireless-pro-dual',
                'brand' => 'Rode',
                'model_series' => 'Wireless Audio',
                'image' => 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?auto=format&fit=crop&w=800&q=80',
                'daily_price' => 120000,
                'deposit_price' => 200000,
                'stock' => 4,
                'status' => 'available',
                'sensor' => 'Dual Channel 2.4GHz Digital Audio',
                'video_resolution' => '32-bit Float On-Board Recording (No Clipping)',
                'mount' => 'Cold-shoe / Clip-on',
                'description' => 'Mikrofon nirkabel dual-channel terdepan dengan perekaman internal 32-bit float, timecode sync akurat, dan jangkauan hingga 260m.',
                'includes' => ['2x Transmitter + 1x Receiver', 'Smart Charging Case', '2x Lavalier II Mic Profesional', 'Kabel Lightning, USB-C, 3.5mm TRS', 'Deadcat Windshields'],
                'is_featured' => false,
                'rating' => 4.9,
            ],
        ];

        foreach ($products as $p) {
            Product::updateOrCreate(['slug' => $p['slug']], $p);
        }
    }
}
