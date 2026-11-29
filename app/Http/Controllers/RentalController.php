<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Rent;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function create(Request $request)
    {
        $selectedProduct = null;
        if ($request->has('product_id')) {
            $selectedProduct = Product::find($request->product_id);
        }

        $products = Product::where('status', 'available')
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('rental.create', compact('selectedProduct', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'customer_name' => 'required|string|max:120',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email|max:100',
            'customer_nik' => 'required|string|max:30',
            'customer_address' => 'required|string|max:500',
            'guarantee_type' => 'required|string|in:KTP Asli,SIM A/C,Paspor,Kartu Mahasiswa',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string|max:500',
        ], [
            'product_id.required' => 'Pilih kamera atau alat yang ingin disewa.',
            'customer_name.required' => 'Nama lengkap wajib diisi sesuai kartu identitas.',
            'customer_phone.required' => 'Nomor WhatsApp aktif wajib diisi untuk konfirmasi.',
            'customer_nik.required' => 'Nomor Identitas (NIK KTP / SIM) wajib diisi untuk verifikasi jaminan.',
            'customer_address.required' => 'Alamat domisili lengkap wajib diisi.',
            'start_date.after_or_equal' => 'Tanggal mulai sewa tidak boleh sebelum hari ini.',
            'end_date.after_or_equal' => 'Tanggal selesai sewa harus sama atau setelah tanggal mulai sewa.',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);
        
        // Calculate days (inclusive minimum 1 day)
        $durationDays = max(1, $startDate->diffInDays($endDate) + 1);
        $totalPrice = $durationDays * $product->daily_price;

        $rent = Rent::create([
            'product_id' => $product->id,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'] ?? null,
            'customer_nik' => $validated['customer_nik'],
            'customer_address' => $validated['customer_address'],
            'guarantee_type' => $validated['guarantee_type'],
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'duration_days' => $durationDays,
            'price_per_day' => $product->daily_price,
            'total_price' => $totalPrice,
            'payment_method' => $validated['payment_method'],
            'payment_status' => 'pending',
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('rental.show', $rent->rental_code)
            ->with('success', 'Permintaan booking sewa kamera berhasil dibuat! Simpan kode booking Anda.');
    }

    public function show(string $rentalCode)
    {
        $rent = Rent::with('product.category')
            ->where('rental_code', $rentalCode)
            ->firstOrFail();

        return view('rental.show', compact('rent'));
    }

    public function track(Request $request)
    {
        $rent = null;
        $searchQuery = $request->input('code');

        if ($searchQuery) {
            $rent = Rent::with('product')
                ->where('rental_code', trim($searchQuery))
                ->orWhere('customer_phone', trim($searchQuery))
                ->latest()
                ->first();
        }

        return view('rental.track', compact('rent', 'searchQuery'));
    }
}
