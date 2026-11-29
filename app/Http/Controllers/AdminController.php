<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Rent;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_revenue' => Rent::where('payment_status', 'paid')->sum('total_price'),
            'active_rentals' => Rent::where('status', 'active')->count(),
            'pending_rentals' => Rent::where('status', 'pending')->count(),
            'total_products' => Product::count(),
        ];

        $recentRentals = Rent::with('product')->latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recentRentals'));
    }

    public function rentals(Request $request)
    {
        $query = Rent::with('product');

        if ($status = $request->input('status')) {
            if ($status !== 'all') {
                $query->where('status', $status);
            }
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('rental_code', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $rentals = $query->latest()->paginate(15)->withQueryString();

        return view('admin.rentals', compact('rentals'));
    }

    public function updateRentalStatus(Request $request, Rent $rent)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,active,completed,cancelled',
            'payment_status' => 'required|in:pending,paid,refunded',
        ]);

        $rent->update($validated);

        return back()->with('success', "Status penyewaan #{$rent->rental_code} berhasil diperbarui.");
    }

    public function deleteRental(Rent $rent)
    {
        $code = $rent->rental_code;
        $rent->delete();

        return back()->with('success', "Data penyewaan #{$code} berhasil dihapus.");
    }

    public function products()
    {
        $products = Product::with('category')->latest()->paginate(12);
        $categories = Category::all();

        return view('admin.products', compact('products', 'categories'));
    }

    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'brand' => 'required|string|max:60',
            'daily_price' => 'required|numeric|min:0',
            'deposit_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'required|in:available,rented,maintenance',
            'image' => 'nullable|url',
            'sensor' => 'nullable|string',
            'video_resolution' => 'nullable|string',
            'mount' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(4);
        $validated['deposit_price'] = $validated['deposit_price'] ?? 0;
        $validated['includes'] = ['Baterai Original', 'Charger', 'SD Card', 'Tas Kamera'];

        Product::create($validated);

        return back()->with('success', 'Produk kamera baru berhasil ditambahkan ke katalog!');
    }

    public function updateProduct(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'brand' => 'required|string|max:60',
            'daily_price' => 'required|numeric|min:0',
            'deposit_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'required|in:available,rented,maintenance',
            'image' => 'nullable|url',
            'sensor' => 'nullable|string',
            'video_resolution' => 'nullable|string',
            'mount' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $product->update($validated);

        return back()->with('success', 'Data produk kamera berhasil diperbarui!');
    }

    public function deleteProduct(Product $product)
    {
        $name = $product->name;
        $product->delete();

        return back()->with('success', "Kamera {$name} berhasil dihapus dari sistem.");
    }
}
