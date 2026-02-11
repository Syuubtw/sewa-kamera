@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2 class="text-center fw-bold mb-4">Katalog Kamera</h2>

    <div class="row">
        @foreach ($kameras as $kamera)
        <div class="col-md-4 mb-4">
            <div class="card shadow-lg">
                <img src="{{ asset('images/'.$kamera->gambar) }}" class="card-img-top"
                     alt="{{ $kamera->nama }}" style="height:250px; object-fit:cover;">

                <div class="card-body">
                    <h5 class="card-title fw-bold">{{ $kamera->nama }}</h5>
                    <p class="card-text text-muted">
                        Harga: <strong>Rp{{ number_format($kamera->harga, 0, ',', '.') }}</strong> /hari
                    </p>

                    <a href="{{ route('kamera.show', $kamera->id) }}" 
                       class="btn btn-info w-100 mb-2 text-white">
                        Lihat Detail
                    </a>

                    <a href="{{ route('kamera.pesan', $kamera->id) }}" 
                       class="btn btn-primary w-100">
                        Pesan Kamera
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection
