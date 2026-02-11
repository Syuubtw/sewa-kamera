@extends('layout')

@section('content')
<style>
    body {
        background: #f5f7fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .form-container {
        max-width: 800px;
        margin: 40px auto;
        background: #ffffff;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    h2 {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 20px;
        text-align: center;
        color: #333;
    }

    label {
        font-weight: 600;
        margin-bottom: 5px;
        display: block;
        color: #333;
    }

    input, select, textarea {
        width: 100%;
        padding: 10px 12px;
        border-radius: 8px;
        border: 1px solid #ccc;
        margin-bottom: 15px;
        transition: .2s;
        font-size: 15px;
    }

    input:focus, select:focus, textarea:focus {
        border-color: #4A8FE7;
        box-shadow: 0 0 5px rgba(74, 143, 231, 0.4);
    }

    button {
        width: 100%;
        background: #4A8FE7;
        border: none;
        padding: 12px;
        color: white;
        border-radius: 10px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: .2s;
    }

    button:hover {
        background: #3c7bd3;
    }

    .row {
        display: flex;
        gap: 15px;
    }

    .row div {
        flex: 1;
    }

    @media(max-width: 600px) {
        .row {
            flex-direction: column;
        }
    }
</style>

<h2>Form Penyewaan Kamera</h2>

<form action="{{ route('rent.store') }}" method="POST">
    @csrf

    <label>Kamera</label>
    <select name="product_id" required>
        <option value="">-- Pilih --</option>
        @foreach ($products as $p)
            <option value="{{ $p->id }}"
                {{ isset($product) && $product->id == $p->id ? 'selected' : '' }}>
                {{ $p->title }}
            </option>
        @endforeach
    </select>

    <label>Nama</label>
    <input type="text" name="customer_name" required>

    <label>Telepon</label>
    <input type="text" name="customer_phone" required>

    <label>Alamat</label>
    <textarea name="customer_address" required></textarea>

    <label>Tanggal Mulai</label>
    <input type="date" name="start_date" required>

    <label>Durasi (hari)</label>
    <input type="number" name="duration_days" min="1" required>

    <button type="submit">Sewa</button>
</form>
@endsection
