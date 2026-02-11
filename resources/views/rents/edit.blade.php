@extends('layouts.app')

@section('content')

<h2>Edit Data Penyewaan</h2>

<div class="form-box">

    {{-- Tampilkan error --}}
    @if ($errors->any())
        <div class="alert alert-danger" style="background:#ffdddd; padding:10px; border:1px solid red; margin-bottom:15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('rents.update', $rent->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- INPUT PRODUCT WAJIB ADA --}}
        <label>Pilih Produk</label>
        <select name="product_id" required>
            @foreach ($products as $product)
                <option value="{{ $product->id }}"
                    {{ $rent->product_id == $product->id ? 'selected' : '' }}>
                    {{ $product->title }} - Rp {{ number_format($product->price, 0, ',', '.') }}
                </option>
            @endforeach
        </select>

        <label>Nama Penyewa</label>
        <input type="text" name="customer_name" value="{{ $rent->customer_name }}" required>

        <label>Nomor Telepon</label>
        <input type="text" name="customer_phone" value="{{ $rent->customer_phone }}" required>

        <label>Tanggal Mulai</label>
        <input type="date" name="start_date" value="{{ $rent->start_date }}" required>

        <label>Durasi (hari)</label>
        <input type="number" name="duration_days" value="{{ $rent->duration_days }}" required>

        <label>Alamat</label>
        <input type="text" name="customer_address" value="{{ $rent->customer_address }}" required>

        <label>Status</label>
        <select name="status">
            <option value="pending" {{ $rent->status == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="approved" {{ $rent->status == 'approved' ? 'selected' : '' }}>Approved</option>
            <option value="finished" {{ $rent->status == 'finished' ? 'selected' : '' }}>Finished</option>
        </select>

        <button type="submit" class="btn-save">Simpan Perubahan</button>

    </form>

</div>

@endsection
