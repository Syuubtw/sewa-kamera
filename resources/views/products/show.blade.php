@extends('layout')

@section('content')

<div style="display:flex; gap:35px;">

    <div>
        <img src="{{ asset('images/' . $product->image) }}"
             style="width:450px; border-radius:12px;">
    </div>

    <div style="background:white; padding:25px; border-radius:12px; width:100%;">
        <h2>{{ $product->name }}</h2>

        <h3 style="margin-top:15px;">Spesifikasi Kamera</h3>
        <ul style="line-height:27px;">
            <li><strong>Tipe:</strong> {{ $product->tipe }}</li>
            <li><strong>Resolusi:</strong> {{ $product->resolusi }}</li>
            <li><strong>Sensor:</strong> {{ $product->sensor }}</li>
            <li><strong>Lensa:</strong> {{ $product->lensa }}</li>
            <li><strong>Fitur:</strong> {{ $product->fitur }}</li>
        </ul>

        <h3 style="margin-top:20px;">Harga Sewa</h3>
        <p><strong>Rp {{ number_format($product->price, 0, ',', '.') }} / hari</strong></p>

        <br>

        <a href="{{ route('rents.create', ['product_id' => $product->id]) }}"
           style="background:black; color:white; padding:15px; border-radius:10px; text-decoration:none;">
           Sewa Kamera Ini 📸
        </a>
    </div>
</div>

@endsection
