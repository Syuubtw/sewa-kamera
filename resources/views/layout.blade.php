<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sewa Kamera</title>

    <style>
        body {
            margin: 0;
            display: flex;
            font-family: Arial;
        }
        .sidebar {
            width: 250px;
            background: black;
            min-height: 100vh;
            padding: 20px;
            color: white;
        }
        .sidebar a {
            display: block;
            padding: 12px;
            margin-bottom: 10px;
            color: white;
            background: #333;
            border-radius: 5px;
            text-decoration: none;
        }
        .sidebar a:hover {
            background: #555;
        }
        .content {
            flex: 1;
            padding: 30px;
            background: #f3f3f3;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Menu</h2>
    <a href="{{ route('catalog') }}">📷 Catalog Kamera</a>
    <a href="{{ route('rents.create') }}">📝 Pesan Kamera</a>
    <a href="{{ route('rents.index') }}">📄 Data Penyewaan</a>
</div>

<div class="content">
    @yield('content')
</div>

</body>
</html>
