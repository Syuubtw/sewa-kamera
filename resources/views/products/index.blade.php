@extends('layout')

@section('content')
<h1>Catalog Kamera Sony</h1>

<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 25px; margin-top: 20px;">
@foreach($products as $product)
    <div style="background: white; padding: 20px; border-radius: 12px; text-align:center;">
        <img src="{{ asset('images/' . $product->image) }}" 
             style="width:100%; border-radius:10px; height:230px; object-fit:cover;">

        <h3 style="margin-top:10px;">{{ $product->title }}</h3>
        <p>Rp {{ number_format($product->price, 0, ',', '.') }}</p>

        <a href="{{ route('product.show', $product->id) }}"
           style="background:black; color:white; padding:10px 18px; border-radius:10px; text-decoration:none;">
           Lihat Detail
        </a>
    </div>
@endforeach
</div>

@endsection
