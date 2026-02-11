@extends('layout')

@section('content')

<h2>Form Pemesanan Kamera</h2>

<form method="POST" action="{{ route('rent.store') }}">
    @csrf

    <label>Nama:</label>
    <input type="text" name="nama" required><br><br>

    <label>Telepon:</label>
    <input type="text" name="telepon" required><br><br>

    <label>Pilih Kamera:</label>
    <select name="product_id" required>
        @foreach($products as $p)
        <option value="{{ $p->id }}">{{ $p->name }} (Rp {{ number_format($p->price) }})</option>
        @endforeach
    </select><br><br>

    <label>Lama Sewa (hari):</label>
    <input type="number" name="lama_sewa" required><br><br>

    <button type="submit">Simpan</button>

</form>

@endsection
