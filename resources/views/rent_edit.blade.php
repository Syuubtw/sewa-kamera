@extends('layout')

@section('content')

<h2>Edit Pesanan</h2>

<form method="POST" action="{{ route('rent.update', $rent->id) }}">
    @csrf
    @method('PUT')

    <label>Nama:</label>
    <input type="text" name="nama" value="{{ $rent->nama }}" required><br><br>

    <label>Telepon:</label>
    <input type="text" name="telepon" value="{{ $rent->telepon }}" required><br><br>

    <label>Pilih Kamera:</label>
    <select name="product_id" required>
        @foreach($products as $p)
        <option value="{{ $p->id }}" {{ $p->id == $rent->product_id ? 'selected' : '' }}>
            {{ $p->name }} (Rp {{ number_format($p->price) }})
        </option>
        @endforeach
    </select><br><br>

    <label>Lama Sewa:</label>
    <input type="number" name="lama_sewa" value="{{ $rent->lama_sewa }}" required><br><br>

    <button type="submit">Update</button>
</form>

@endsection
