<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Camera Rent Digital</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <style>
        :root{
            --accent:#111;
            --muted:#f4f4f4;
            --card:#ffffff;
            --text:#222;
        }
        body { margin:0; font-family: Inter, Arial, sans-serif; background:var(--muted); color:var(--text); }
        .app { display:flex; min-height:100vh; }
        .sidebar { width:260px; background:var(--card); box-shadow:2px 0 10px rgba(0,0,0,0.05); padding:22px; }
        .brand { font-weight:800; font-size:20px; color:var(--accent); margin-bottom:16px; }
        .nav { margin-top:18px; }
        .nav a { display:block; padding:10px 12px; color:var(--accent); text-decoration:none; border-radius:8px; margin-bottom:6px;}
        .nav a:hover { background:#f0f0f0; }
        .content { flex:1; padding:24px; }
        .topbar { display:flex; align-items:center; justify-content:space-between; margin-bottom:18px;}
        .card { background:var(--card); padding:18px; border-radius:12px; box-shadow: 0 6px 18px rgba(0,0,0,0.04); }
        .btn { background:var(--accent); color:white; padding:10px 14px; border-radius:8px; text-decoration:none; display:inline-block; }
        .muted { color:#666; font-size:14px; }
        .product-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(240px,1fr)); gap:20px; }
        .product-card img { width:100%; height:170px; object-fit:cover; border-radius:10px; background:#eee; }
        .product-card .title { font-weight:700; margin-top:10px; }
        .product-card .price { color:#0a7a0a; font-weight:700; margin-top:6px; }
        .back{ display:inline-block; margin-top:12px; color:var(--accent); text-decoration:none;}
        form.inline { display:flex; gap:8px; align-items:center; }
        input, textarea, select { padding:10px; border-radius:8px; border:1px solid #e7e7e7; width:100%; }
    </style>
</head>
<body>
    <div class="app">
        <aside class="sidebar">
            <div class="brand">Camera Rent Digital</div>

            <div class="nav">
                <a href="{{ route('catalog') }}">Beranda / Catalog Kamera</a>
                <a href="{{ route('rents.create') }}"> Sewa Kamera</a>
                <a href="{{ route('rents.index') }}"> Detail Pemesanan</a>

            </div>

            <div style="margin-top:20px; font-size:13px;" class="muted">
                <div><strong>Info:</strong></div>
                <div>Semua gambar diambil dari koleksi. Pilih kamera, klik "Sewa Sekarang" untuk isi form.</div>
            </div>
        </aside>

        <main class="content">
            <div class="topbar">
                <div><h2 style="margin:0">Camera Rent Digital</h2><div class="muted">Sewa kamera mudah dan cepat</div></div>
                <a class="btn" href="{{ route('catalog') }}">Lihat Katalog</a>

            </div>

            @if(session('success'))
                <div style="margin-bottom:12px;" class="card">
                    <strong>Sukses:</strong> {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
