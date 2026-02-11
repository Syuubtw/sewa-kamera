<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductsTableSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'title'=>'Sony A7',
                'image'=>'SonyA7.jpg',
                'price'=>150000,
                'specs'=>[
                    'Sensor'=>'24.3MP Full-Frame Exmor CMOS',
                    'ISO'=>'100–25600',
                    'Video'=>'Full HD 1080p',
                    'Autofocus'=>'117-point Phase Detection',
                    'IBIS'=>'No'
                ],
                'description'=>'Sony A7 generasi pertama: ... (ringkasan lengkap).',
            ],
            [
                'title'=>'Sony A7 II',
                'image'=>'SonyA7ii.jpg',
                'price'=>200000,
                'specs'=>[
                    'Sensor'=>'24.3MP Full-Frame',
                    'ISO'=>'100–25600',
                    'Video'=>'Full HD 1080p',
                    'Autofocus'=>'117-point Phase Detection',
                    'IBIS'=>'5-axis'
                ],
                'description'=>'Sony A7 II dengan IBIS 5-axis, lebih stabil untuk video dan low-light...',
            ],
            [
                'title'=>'Sony A7 III',
                'image'=>'SonyA7iii.jpg',
                'price'=>350000,
                'specs'=>[
                    'Sensor'=>'24.2MP Full-Frame BSI',
                    'ISO'=>'100–51200',
                    'Video'=>'4K UHD',
                    'Autofocus'=>'693 AF Points + Eye AF',
                    'IBIS'=>'5-axis'
                ],
                'description'=>'Sony A7 III: hybrid terbaik untuk foto & video...',
            ],
            [
                'title'=>'Sony A7 IV',
                'image'=>'SonyA7iv.jpg',
                'price'=>500000,
                'specs'=>[
                    'Sensor'=>'33MP Full-Frame',
                    'ISO'=>'100–51200',
                    'Video'=>'4K 60fps 10-bit',
                    'Autofocus'=>'759 AF Points',
                    'IBIS'=>'5-axis'
                ],
                'description'=>'Sony A7 IV: kamera hybrid profesional...',
            ],
            [
                'title'=>'Sony A7S',
                'image'=>'SonyA7s.jpg',
                'price'=>150000,
                'specs'=>[
                    'Sensor'=>'12MP Full-Frame',
                    'ISO'=>'100–409600',
                    'Video'=>'4K External',
                    'Autofocus'=>'Contrast AF',
                    'IBIS'=>'No'
                ],
                'description'=>'Sony A7S: unggul di low-light...',
            ],
            [
                'title'=>'Sony A7S II',
                'image'=>'SonyA7sii.jpg',
                'price'=>250000,
                'specs'=>[
                    'Sensor'=>'12MP Full-Frame',
                    'ISO'=>'100–409600',
                    'Video'=>'4K Internal',
                    'Autofocus'=>'169 AF Points',
                    'IBIS'=>'5-axis'
                ],
                'description'=>'Sony A7S II: 4K internal + IBIS...',
            ],
            [
                'title'=>'Sony A7S III',
                'image'=>'SonyA7siii.jpg',
                'price'=>400000,
                'specs'=>[
                    'Sensor'=>'12MP Full-Frame BSI',
                    'ISO'=>'80–409600',
                    'Video'=>'4K 120fps 10-bit',
                    'Autofocus'=>'759 AF Points',
                    'IBIS'=>'5-axis'
                ],
                'description'=>'Sony A7S III: raja video mirrorless...',
            ],
            [
                'title'=>'Sony A7C',
                'image'=>'SonyA7C.jpg',
                'price'=>300000,
                'specs'=>[
                    'Sensor'=>'24.2MP Full-Frame',
                    'ISO'=>'100–51200',
                    'Video'=>'4K 30fps',
                    'Autofocus'=>'693 AF Points',
                    'IBIS'=>'5-axis'
                ],
                'description'=>'Sony A7C: compact full-frame terbaik untuk travel...',
            ],
            [
                'title'=>'Sony A7C II',
                'image'=>'SonyA7Cii.jpg',
                'price'=>500000,
                'specs'=>[
                    'Sensor'=>'33MP Full-Frame',
                    'ISO'=>'100–51200',
                    'Video'=>'4K 60fps 10-bit',
                    'Autofocus'=>'AI Tracking AF',
                    'IBIS'=>'5-axis'
                ],
                'description'=>'Sony A7C II: compact hybrid pro...',
            ],
        ];

        foreach ($products as $p) {
            Product::create([
                'title'=>$p['title'],
                'image'=>$p['image'],
                'price'=>$p['price'],
                'specs'=>$p['specs'],
                'description'=>$p['description'],
            ]);
        }
    }
}
