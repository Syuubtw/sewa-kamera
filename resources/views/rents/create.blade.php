@extends('layouts.app')

@section('content')
<div class="card">
    <h3 style="margin:0">Form Penyewaan</h3>
    <p class="muted">Isi data pemesan untuk menyewa kamera.</p>
</div>

<div style="height:16px"></div>

<div class="card">
    <form action="{{ route('rent.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <input type="hidden" name="product_id" value="{{ $product->id ?? old('product_id') }}">

        <div style="display:flex; gap:12px;">
            <div style="flex:1">
                <label>Nama Lengkap</label>
                <input type="text" name="customer_name" value="{{ old('customer_name') }}" required>
            </div>
            <div style="width:220px;">
                <label>Telepon</label>
                <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" required>
            </div>
        </div>

        <div style="margin-top:10px;">
            <label>Alamat</label>
            <textarea name="customer_address">{{ old('customer_address') }}</textarea>
        </div>

        <div style="margin-top:10px; display:flex; gap:12px;">
            <div>
                <label>Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ old('start_date', date('Y-m-d')) }}" required>
            </div>

            <div>
                <label>Durasi (jam)</label>
                <select name="duration_hours" required>
                    <option value="12">12 Jam</option>
                    <option value="24" selected>24 Jam</option>
                    <option value="48">48 Jam (2 hari)</option>
                </select>
            </div>

            <div>
                <label>ID Card (KTP/SIM)</label>
                <input type="file" name="customer_id_card" accept=".jpg,.jpeg,.png,.pdf">
            </div>
        </div>

        @if(isset($product))
            <div style="margin-top:12px;">
                <strong>Produk:</strong> {{ $product->title }} — Rp {{ number_format($product->price,0,',','.') }} / hari
            </div>
        @else
            <div style="margin-top:12px;">
                <label>Pilih Produk</label>
                <select name="product_id" required>
                    <option value="">-- Pilih Kamera --</option>
                    @foreach(\App\Models\Product::all() as $p)
                        <option value="{{ $p->id }}">{{ $p->title }} — Rp {{ number_format($p->price,0,',','.') }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div style="margin-top:14px;">
            <button class="btn" type="submit">Kirim Pesanan</button>
            <a class="back" href="{{ url()->previous() }}">Batal</a>
        </div>
    </form>
</div>
@endsection
