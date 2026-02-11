<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Detail Kamera</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f5f5f5;
    margin: 0;
    padding: 20px;
}

.container {
    max-width: 900px;
    margin: auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0px 5px 15px rgba(0,0,0,0.1);
}

img {
    width: 100%;
    height: 350px;
    object-fit: contain;
    margin-bottom: 20px;
}

h2 {
    margin-bottom: 10px;
}

.price {
    font-size: 22px;
    font-weight: bold;
    color: #333;
}

.description {
    margin: 15px 0;
    line-height: 1.6;
}

.back-btn {
    display: inline-block;
    padding: 10px 15px;
    background: black;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    margin-top: 20px;
}

.back-btn:hover {
    background: #444;
}
</style>
</head>
<body>

<div class="container">

    <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->title }}">

    <h2>{{ $product->title }}</h2>

    <div class="price">Rp {{ number_format($product->price) }} / hari</div>

    <div class="description">
        <strong>Deskripsi:</strong><br>
        {!! nl2br(e($product->description)) !!}
    </div>

    <div class="description">
        <strong>Spesifikasi:</strong><br>
        {!! nl2br(e($product->specs)) !!}
    </div>

    <a href="{{ route('catalog') }}" class="back-btn">← Back to Catalog</a>

</div>

</body>
</html>
