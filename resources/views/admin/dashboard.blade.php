@extends('layouts.app')

@section('title', 'Admin Dashboard - LensRent Pro Portal')

@section('content')
<div class="py-10 bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Dashboard Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8 pb-6 border-b border-slate-800">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Panel Manajemen</span>
                <h1 class="text-3xl font-extrabold text-white mt-1">Dashboard Pengelola LensRent</h1>
                <p class="text-xs text-slate-400 mt-1">Ringkasan transaksi sewa kamera, status peminjaman, dan inventaris barang.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.rentals.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold flex items-center gap-2 border border-slate-700 transition-colors">
                    <i data-lucide="list-ordered" class="w-4 h-4 text-amber-400"></i>
                    <span>Semua Transaksi Sewa</span>
                </a>
                <a href="{{ route('admin.products.index') }}" class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-bold flex items-center gap-2 transition-colors">
                    <i data-lucide="camera" class="w-4 h-4"></i>
                    <span>Kelola Katalog Gear</span>
                </a>
            </div>
        </div>

        <!-- 4 KPI Metrics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-10">
            <!-- Card 1 -->
            <div class="p-6 rounded-3xl bg-slate-900 border border-slate-800 relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-400">Total Omzet Lunas</span>
                    <div class="w-8 h-8 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center">
                        <i data-lucide="wallet" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-white mt-3">
                    Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}
                </div>
                <span class="text-[11px] text-emerald-400 font-medium block mt-1">Transaksi Lunas Berhasil</span>
            </div>

            <!-- Card 2 -->
            <div class="p-6 rounded-3xl bg-slate-900 border border-slate-800 relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-400">Unit Sedang Disewa</span>
                    <div class="w-8 h-8 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center">
                        <i data-lucide="camera" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-white mt-3">
                    {{ $stats['active_rentals'] }} Transaksi
                </div>
                <span class="text-[11px] text-blue-400 font-medium block mt-1">Unit di Lapangan</span>
            </div>

            <!-- Card 3 -->
            <div class="p-6 rounded-3xl bg-slate-900 border border-slate-800 relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-400">Menunggu Konfirmasi</span>
                    <div class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center">
                        <i data-lucide="clock" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-white mt-3">
                    {{ $stats['pending_rentals'] }} Booking
                </div>
                <span class="text-[11px] text-amber-400 font-medium block mt-1">Perlu Verifikasi Admin</span>
            </div>

            <!-- Card 4 -->
            <div class="p-6 rounded-3xl bg-slate-900 border border-slate-800 relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-400">Total Katalog Gear</span>
                    <div class="w-8 h-8 rounded-xl bg-purple-500/10 text-purple-400 flex items-center justify-center">
                        <i data-lucide="layers" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-white mt-3">
                    {{ $stats['total_products'] }} Tipe Kamera
                </div>
                <span class="text-[11px] text-purple-400 font-medium block mt-1">Aktif di Sistem</span>
            </div>
        </div>

        <!-- Recent Rentals Table Card -->
        <div class="rounded-3xl bg-slate-900 border border-slate-800 overflow-hidden shadow-2xl">
            <div class="p-6 border-b border-slate-800 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-white">Transaksi Penyewaan Terbaru</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Daftar booking terbaru yang masuk ke sistem.</p>
                </div>
                <a href="{{ route('admin.rentals.index') }}" class="text-xs font-semibold text-amber-400 hover:text-amber-300">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-950/60 text-slate-400 border-b border-slate-800 uppercase tracking-wider text-[11px]">
                        <tr>
                            <th class="px-6 py-3.5">Kode & Tanggal</th>
                            <th class="px-6 py-3.5">Penyewa & Kontak</th>
                            <th class="px-6 py-3.5">Kamera / Gear</th>
                            <th class="px-6 py-3.5">Durasi & Biaya</th>
                            <th class="px-6 py-3.5">Status Booking</th>
                            <th class="px-6 py-3.5 text-right">Aksi Cepat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($recentRentals as $rent)
                            <tr class="hover:bg-slate-800/40 transition-colors">
                                <!-- Kode & Tanggal -->
                                <td class="px-6 py-4">
                                    <a href="{{ route('rental.show', $rent->rental_code) }}" class="font-mono font-bold text-amber-400 hover:underline">
                                        {{ $rent->rental_code }}
                                    </a>
                                    <span class="text-[11px] text-slate-500 block mt-0.5">{{ $rent->created_at->format('d M Y H:i') }}</span>
                                </td>

                                <!-- Penyewa -->
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-white">{{ $rent->customer_name }}</div>
                                    <div class="text-[11px] text-slate-400 flex items-center gap-1 mt-0.5">
                                        <i data-lucide="phone" class="w-3 h-3 text-emerald-400"></i>
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $rent->customer_phone) }}" target="_blank" class="hover:underline">
                                            {{ $rent->customer_phone }}
                                        </a>
                                    </div>
                                    <span class="text-[10px] text-slate-500 block">Jaminan: {{ $rent->guarantee_type }}</span>
                                </td>

                                <!-- Kamera -->
                                <td class="px-6 py-4">
                                    <div class="font-medium text-white">{{ $rent->product->name }}</div>
                                    <span class="text-[11px] text-slate-400 block">{{ $rent->product->brand }}</span>
                                </td>

                                <!-- Durasi & Total -->
                                <td class="px-6 py-4">
                                    <div class="font-bold text-white">{{ $rent->formatted_total }}</div>
                                    <span class="text-[11px] text-slate-400 block">
                                        {{ $rent->duration_days }} Hari ({{ $rent->start_date->format('d/m') }} - {{ $rent->end_date->format('d/m') }})
                                    </span>
                                </td>

                                <!-- Status Badge & Form -->
                                <td class="px-6 py-4">
                                    <form action="{{ route('admin.rentals.updateStatus', $rent->id) }}" method="POST" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="text-xs px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700 text-white focus:outline-none">
                                            <option value="pending" {{ $rent->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="confirmed" {{ $rent->status === 'confirmed' ? 'selected' : '' }}>Konfirmasi</option>
                                            <option value="active" {{ $rent->status === 'active' ? 'selected' : '' }}>Sedang Disewa</option>
                                            <option value="completed" {{ $rent->status === 'completed' ? 'selected' : '' }}>Selesai</option>
                                            <option value="cancelled" {{ $rent->status === 'cancelled' ? 'selected' : '' }}>Batal</option>
                                        </select>
                                        <input type="hidden" name="payment_status" value="{{ $rent->payment_status }}">
                                    </form>
                                </td>

                                <!-- Aksi -->
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('rental.show', $rent->rental_code) }}" class="p-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 transition-colors" title="Lihat Invoice">
                                            <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                                        </a>
                                        <form action="{{ route('admin.rentals.destroy', $rent->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data sewa ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 transition-colors" title="Hapus Data">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                                    Belum ada transaksi penyewaan kamera.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
