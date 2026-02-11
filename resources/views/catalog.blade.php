<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Catalog Kamera</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f5f5f5;
    margin: 0;
    padding: 20px;
}

h1 {
    text-align: center;
    margin-bottom: 30px;
}

.catalog-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
    padding: 10px;
}

.card {
    background: white;
    padding: 15px;
    border-radius: 12px;
    box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
    text-align: center;
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0px 8px 20px rgba(0,0,0,0.2);
}

.card img {
    width: 100%;
    height: 180px;
    object-fit: contain;
}

.card a {
    display: inline-block;
    margin-top: 10px;
    padding: 8px 15px;
    background: black;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    transition: 0.2s;
}

.card a:hover {
    background: #444;
}
</style>
</head>
<body>

<h1>Catalog Kamera</h1>

<div class="catalog-container">
    @foreach ($products as $p)
    <div class="card">
        <img src="{{ asset('images/' . $p->image) }}" alt="{{ $p->title }}">
        <h3>{{ $p->title }}</h3>
        <p>Rp {{ number_format($p->price) }} / hari</p>
        <a href="{{ route('product.detail', $p->id) }}">Lihat Detail</a>
    </div>
    @endforeach
</div>

</body>
</html>
