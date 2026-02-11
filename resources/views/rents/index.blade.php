@extends('layouts.app')

@section('content')

<h2>Data Penyewaan Kamera</h2>

<a href="{{ route('rents.create') }}" class="btn" style="margin-bottom:15px; display:inline-block;">
    + Tambah Penyewaan
</a>

<div class="product-grid">

    @foreach ($rents as $rent)
    <div class="card product-card">

        <div class="title" style="font-size:18px; font-weight:700;">
            {{ $rent->product->title }}
        </div>

        <div class="muted">Penyewa: <strong>{{ $rent->customer_name }}</strong></div>
        <div class="muted">Telepon: {{ $rent->customer_phone }}</div>
        <div class="muted">Mulai: {{ $rent->start_date }}</div>
        <div class="muted">Durasi: {{ $rent->duration_days }} hari</div>

        <div class="price" style="margin-top:10px;">
            Rp {{ number_format($rent->total_price, 0, ',', '.') }}
        </div>

        <div class="muted" style="margin-top:6px;">
            Status: <strong>{{ $rent->status }}</strong>
        </div>

        <div style="margin-top:12px; display:flex; gap:10px;">
            <a href="{{ route('rents.edit', $rent->id) }}" class="btn" style="padding:8px 12px;">Edit</a>

            <form action="{{ route('rents.destroy', $rent->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn" style="background:#c00; padding:8px 12px;"
                        onclick="return confirm('Hapus data?')">
                    Hapus
                </button>
            </form>
        </div>

    </div>
    @endforeach

</div>

@endsection
