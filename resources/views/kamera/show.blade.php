@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="card shadow-lg p-4">
        <div class="row">

            <div class="col-md-5 text-center">
                <img src="{{ asset('images/'.$kamera->gambar) }}" 
                     class="img-fluid rounded shadow-sm"
                     style="max-height:350px; object-fit:cover;"
                     alt="{{ $kamera->nama }}">
            </div>

            <div class="col-md-7">
                <h2 class="fw-bold">{{ $kamera->nama }}</h2>
                <hr>

                <p><strong>Tipe Kamera :</strong> {{ $kamera->tipe ?? '-' }}</p>
                <p><strong>Resolusi :</strong> {{ $kamera->resolusi ?? '-' }}</p>
                <p><strong>Sensor :</strong> {{ $kamera->sensor ?? '-' }}</p>
                <p><strong>Lensa :</strong> {{ $kamera->lensa ?? '-' }}</p>
                <p><strong>Fitur Tambahan :</strong> {{ $kamera->fitur ?? '-' }}</p>

                <h5 class="mt-3 fw-bold text-success">
                    Harga Sewa : Rp{{ number_format($kamera->harga, 0, ',', '.') }} / hari
                </h5>

                <div class="mt-4">
                    <a href="{{ url('/kamera') }}" class="btn btn-secondary">
                        Kembali
                    </a>

                    <a href="{{ route('kamera.pesan', $kamera->id) }}" 
                       class="btn btn-primary">
                        Pesan Kamera Ini
                    </a>
                </div>

            </div>

        </div>
    </div>

</div>
@endsection
