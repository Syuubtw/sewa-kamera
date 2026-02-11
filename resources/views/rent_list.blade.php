@extends('layout')

@section('content')

<h2>Detail Pemesan</h2>

@foreach($rents as $r)
<div style="background:white;padding:15px;margin:10px 0;border-radius:6px;">
    <p>Nama: {{ $r->nama }}</p>
    <p>Telepon: {{ $r->telepon }}</p>
    <p>Kamera: {{ $r->product->name }}</p>
    <p>Lama sewa: {{ $r->lama_sewa }} hari</p>
    <p>Total harga: Rp {{ number_format($r->total_harga) }}</p>

    <a href="{{ route('rent.edit', $r->id) }}">Edit</a>
</div>
@endforeach

@endsection
