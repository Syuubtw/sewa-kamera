@extends('layouts.app')

@section('title', 'Lacak Status Booking Sewa Kamera - LensRent')

@section('content')
<div class="py-16 bg-slate-950">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Title -->
        <div class="text-center mb-10">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Status Pemesanan</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-white mt-1">Lacak Status Booking Anda</h1>
            <p class="text-sm text-slate-400 mt-2 max-w-lg mx-auto">
                Masukkan Kode Booking (contoh: <span class="text-amber-400 font-mono">LR-20261128-B202</span>) atau nomor WhatsApp yang Anda daftarkan.
            </p>
        </div>

        <!-- Search Form Card -->
        <div class="rounded-3xl bg-slate-900 border border-slate-800 p-6 sm:p-8 mb-10 shadow-xl">
            <form action="{{ route('rental.track') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-grow">
                    <i data-lucide="search" class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2"></i>
                    <input type="text" name="code" value="{{ request('code') }}" required placeholder="Masukkan Kode Booking (LR-...) atau No. WhatsApp" class="w-full pl-12 pr-4 py-3.5 rounded-2xl bg-slate-800 border border-slate-700 text-white text-sm focus:outline-none focus:border-amber-400 font-mono">
                </div>
                <button type="submit" class="px-8 py-3.5 rounded-2xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm flex items-center justify-center gap-2 transition-colors">
                    <i data-lucide="search" class="w-4 h-4"></i>
                    <span>Cari Pesanan</span>
                </button>
            </form>
        </div>

        <!-- Result Box -->
        @if($searchQuery)
            @if($rent)
                <div class="rounded-3xl bg-slate-900 border border-slate-800 p-8 shadow-2xl space-y-8">
                    <!-- Header -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-800">
                        <div>
                            <span class="text-xs text-slate-400 uppercase font-semibold">Kode Booking Ditemukan</span>
                            <h3 class="text-2xl font-extrabold text-white font-mono mt-0.5">{{ $rent->rental_code }}</h3>
                            <span class="text-xs text-slate-400">Atas Nama: <strong class="text-slate-200">{{ $rent->customer_name }}</strong></span>
                        </div>
                        <div class="sm:text-right">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold border {{ $rent->status_badge['bg'] }}">
                                <span class="w-2 h-2 rounded-full bg-current"></span>
                                <span>{{ $rent->status_badge['label'] }}</span>
                            </span>
                        </div>
                    </div>

                    <!-- Progress Step Timeline -->
                    <div>
                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-6">Tahapan Pemesanan</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                            <!-- Step 1 -->
                            <div class="p-4 rounded-2xl {{ in_array($rent->status, ['pending', 'confirmed', 'active', 'completed']) ? 'bg-amber-500/10 border border-amber-500/30 text-amber-400' : 'bg-slate-800/40 border border-slate-800 text-slate-500' }}">
                                <span class="text-xs font-bold block mb-1">1. Menunggu</span>
                                <p class="text-[11px] text-slate-300">Pemesanan diajukan</p>
                            </div>
                            <!-- Step 2 -->
                            <div class="p-4 rounded-2xl {{ in_array($rent->status, ['confirmed', 'active', 'completed']) ? 'bg-blue-500/10 border border-blue-500/30 text-blue-400' : 'bg-slate-800/40 border border-slate-800 text-slate-500' }}">
                                <span class="text-xs font-bold block mb-1">2. Dikonfirmasi</span>
                                <p class="text-[11px] text-slate-300">Unit siap diambil</p>
                            </div>
                            <!-- Step 3 -->
                            <div class="p-4 rounded-2xl {{ in_array($rent->status, ['active', 'completed']) ? 'bg-emerald-500/10 border border-emerald-500/30 text-emerald-400' : 'bg-slate-800/40 border border-slate-800 text-slate-500' }}">
                                <span class="text-xs font-bold block mb-1">3. Sedang Disewa</span>
                                <p class="text-[11px] text-slate-300">Unit dalam pemakaian</p>
                            </div>
                            <!-- Step 4 -->
                            <div class="p-4 rounded-2xl {{ $rent->status === 'completed' ? 'bg-purple-500/10 border border-purple-500/30 text-purple-400' : 'bg-slate-800/40 border border-slate-800 text-slate-500' }}">
                                <span class="text-xs font-bold block mb-1">4. Selesai</span>
                                <p class="text-[11px] text-slate-300">Unit telah kembali</p>
                            </div>
                        </div>
                    </div>

                    <!-- Summary info -->
                    <div class="p-6 rounded-2xl bg-slate-950/80 border border-slate-800 grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                        <div>
                            <span class="text-slate-500 block">Kamera / Unit:</span>
                            <span class="font-bold text-white text-sm block mt-0.5">{{ $rent->product->name }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block">Periode Sewa:</span>
                            <span class="font-medium text-slate-200 block mt-0.5">{{ $rent->start_date->format('d M') }} - {{ $rent->end_date->format('d M Y') }} ({{ $rent->duration_days }} Hari)</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block">Total Biaya:</span>
                            <span class="font-extrabold text-amber-400 text-sm block mt-0.5">{{ $rent->formatted_total }}</span>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <a href="{{ route('rental.show', $rent->rental_code) }}" class="flex-1 py-3 px-4 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs flex items-center justify-center gap-2 transition-colors">
                            <i data-lucide="file-text" class="w-4 h-4"></i>
                            <span>Buka Nota & Invoice Lengkap</span>
                        </a>
                        <a href="https://wa.me/6281234567890?text={{ urlencode('Halo LensRent, saya ingin cek status rental #' . $rent->rental_code) }}" target="_blank" class="py-3 px-4 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-semibold text-xs flex items-center justify-center gap-2 transition-colors">
                            <i data-lucide="message-circle" class="w-4 h-4 text-emerald-400"></i>
                            <span>Hubungi Admin</span>
                        </a>
                    </div>
                </div>
            @else
                <div class="text-center py-12 bg-slate-900 rounded-3xl border border-slate-800 p-8">
                    <i data-lucide="alert-circle" class="w-12 h-12 text-amber-400 mx-auto mb-3"></i>
                    <h3 class="text-lg font-bold text-white">Pesanan Tidak Ditemukan</h3>
                    <p class="text-sm text-slate-400 mt-1 max-w-sm mx-auto">
                        Tidak ada data penyewaan dengan kode booking atau nomor "{{ $searchQuery }}". Mohon cek kembali ejaan kode Anda.
                    </p>
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
