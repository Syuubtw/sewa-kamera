<?php

namespace App\Http\Controllers;

class CameraController extends Controller
{
    private $products = [
        1 => [
            'id' => 1,
            'title' => 'Canon EOS R6',
            'price' => 250000,
            'image' => '/images/canonr6.jpg',
            'description' => 'Kamera mirrorless unggulan dengan performa tinggi untuk foto dan video.',
            'specs' => [
                'Resolusi' => '20.1 MP',
                'ISO' => '100 - 102400',
                'Video' => '4K 60fps',
                'Stabilizer' => 'In-Body IS',
                'Mount' => 'RF Mount'
            ]
        ],
        2 => [
            'id' => 2,
            'title' => 'Sony A7III',
            'price' => 300000,
            'image' => '/images/sonya7iii.jpg',
            'description' => 'Kamera full-frame profesional favorit videografer.',
            'specs' => [
                'Resolusi' => '24.2 MP',
                'ISO' => '50 - 204800',
                'Video' => '4K UHD',
                'Autofocus' => '693 phase detection points',
                'Mount' => 'E-Mount'
            ]
        ],
        3 => [
            'id' => 3,
            'title' => 'Fujifilm X-T4',
            'price' => 220000,
            'image' => '/images/fujix4.jpg',
            'description' => 'Kamera stylish untuk foto warna terbaik dan stabilizer kuat.',
            'specs' => [
                'Resolusi' => '26.1 MP',
                'ISO' => '160 - 12800',
                'Video' => '4K DCI 60fps',
                'Stabilizer' => 'IBIS 6.5 stops',
                'Mount' => 'X-Mount'
            ]
        ],
    ];

    public function index()
    {
        return view('products.index', ['products' => $this->products]);
    }

    public function show($id)
    {
        $kamera = Kamera::findOrFail($id);{
        return view('kamera.show', compact('kamera'));
        }

        return view('products.show', ['product' => $this->products[$id]]);
    }
}
