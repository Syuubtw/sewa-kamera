<?php

namespace App\Http\Controllers;

use App\Models\Rent;
use App\Models\Product;
use Illuminate\Http\Request;

class RentController extends Controller
{
    public function index()
{
    $rents = Rent::with('product')->latest()->get();
    $products = Product::all(); // 🔥 WAJIB karena dipakai di view

    return view('rents.index', compact('rents', 'products'));
}


    public function create($id = null, $duration = null)
{
    // Kalau id ada → ambil produk berdasarkan ID
    $product = $id ? Product::findOrFail($id) : null;

    // Untuk dropdown tetap ambil semua produk
    $products = Product::all();

    return view('rents.form', compact('product', 'duration', 'products'));
}

    public function store(Request $request)
    {
        $request->validate([
            'product_id'      => 'required',
            'customer_name'   => 'required',
            'customer_phone'  => 'required',
            'customer_address'=> 'required',
            'start_date'      => 'required|date',
            'duration_days'   => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        $total = $product->price * $request->duration_days;

        Rent::create([
            'product_id'      => $product->id,
            'customer_name'   => $request->customer_name,
            'customer_phone'  => $request->customer_phone,
            'customer_address'=> $request->customer_address,
            'start_date'      => $request->start_date,
            'duration_days'   => $request->duration_days,
            'total_price'     => $total,
            'status'          => 'pending',
        ]);

        return redirect()->route('rents.index')->with('success', 'Penyewaan berhasil ditambahkan!');
    }
    public function edit($id)
{
    $rent = Rent::findOrFail($id);
    $products = Product::all();

    return view('rents.edit', compact('rent', 'products'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'product_id'      => 'required',
        'customer_name'   => 'required',
        'customer_phone'  => 'required',
        'customer_address'=> 'required',
        'start_date'      => 'required|date',
        'duration_days'   => 'required|integer|min:1',
    ]);

    $rent = Rent::findOrFail($id);
    $product = Product::findOrFail($request->product_id);

    $total = $product->price * $request->duration_days;

    $rent->update([
        'product_id'      => $product->id,
        'customer_name'   => $request->customer_name,
        'customer_phone'  => $request->customer_phone,
        'customer_address'=> $request->customer_address,
        'start_date'      => $request->start_date,
        'duration_days'   => $request->duration_days,
        'total_price'     => $total,
    ]);

    return redirect()->route('rents.index')->with('success', 'Pesanan berhasil diupdate!');
}

public function destroy($id)
{
    $rent = Rent::findOrFail($id);
    $rent->delete();

    return redirect()->route('rents.index')->with('success', 'Pesanan berhasil dihapus!');
}

}
