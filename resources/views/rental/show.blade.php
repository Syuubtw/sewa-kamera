@extends('layouts.app')

@section('title', 'Bukti Booking #' . $rent->rental_code . ' - LensRent')

@section('content')
<div class="py-12 bg-slate-950">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Top Action Bar (No-Print) -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-8 no-print">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-400 hover:text-white">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali ke Beranda</span>
            </a>
            <div class="flex items-center gap-3">
                <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold flex items-center gap-2 border border-slate-700 transition-colors">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    <span>Cetak Invoice / Bukti Booking</span>
                </button>
                <a href="https://wa.me/6281234567890?text={{ urlencode('Halo LensRent, saya ingin konfirmasi booking sewa kamera dengan kode: ' . $rent->rental_code . ' atas nama ' . $rent->customer_name) }}" target="_blank" class="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-bold flex items-center gap-2 transition-colors">
                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                    <span>Konfirmasi ke WhatsApp Admin</span>
                </a>
            </div>
        </div>

        <!-- The Printable Invoice Paper Card -->
        <div class="rounded-3xl bg-slate-900 border border-slate-800 p-8 sm:p-12 shadow-2xl text-slate-100">
            <!-- Header Invoice -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6 pb-8 border-b border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-amber-500 flex items-center justify-center text-slate-950 font-bold">
                        <i data-lucide="camera" class="w-6 h-6 stroke-[2.5]"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-extrabold tracking-tight text-white">Lens<span class="text-amber-400">Rent</span></h2>
                        <span class="text-xs text-slate-400">Invoice & Tanda Bukti Booking Resmi</span>
                    </div>
                </div>

                <div class="sm:text-right">
                    <div class="text-xs text-slate-400 uppercase font-bold tracking-wider">Kode Referensi Sewa</div>
                    <div class="text-xl font-extrabold text-amber-400 font-mono mt-0.5">{{ $rent->rental_code }}</div>
                    <div class="mt-2 inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border {{ $rent->status_badge['bg'] }}">
                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                        <span>{{ $rent->status_badge['label'] }}</span>
                    </div>
                </div>
            </div>

            <!-- Customer & Rental Details Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 py-8 border-b border-slate-800 text-xs">
                <!-- Customer Info -->
                <div class="space-y-2">
                    <span class="text-slate-400 font-semibold uppercase tracking-wider block mb-2">Informasi Penyewa</span>
                    <div>
                        <span class="text-slate-400">Nama Peminjam:</span>
                        <span class="font-bold text-white text-sm block">{{ $rent->customer_name }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400">Nomor WhatsApp:</span>
                        <span class="text-slate-200 block">{{ $rent->customer_phone }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400">Nomor Identitas (NIK / SIM):</span>
                        <span class="text-slate-200 block font-mono">{{ $rent->customer_nik }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400">Dokumen Jaminan:</span>
                        <span class="text-amber-400 font-semibold block">{{ $rent->guarantee_type }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400">Alamat Domisili:</span>
                        <span class="text-slate-200 block">{{ $rent->customer_address }}</span>
                    </div>
                </div>

                <!-- Schedule & Payment Info -->
                <div class="space-y-2">
                    <span class="text-slate-400 font-semibold uppercase tracking-wider block mb-2">Jadwal & Pembayaran</span>
                    <div>
                        <span class="text-slate-400">Periode Sewa:</span>
                        <span class="font-bold text-white text-sm block">
                            {{ $rent->start_date->format('d M Y') }} s/d {{ $rent->end_date->format('d M Y') }}
                        </span>
                    </div>
                    <div>
                        <span class="text-slate-400">Durasi Pemakaian:</span>
                        <span class="text-slate-200 block font-semibold">{{ $rent->duration_days }} Hari</span>
                    </div>
                    <div>
                        <span class="text-slate-400">Metode Pembayaran:</span>
                        <span class="text-slate-200 block">{{ $rent->payment_method }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400">Status Pembayaran:</span>
                        <span class="inline-block mt-0.5 px-2.5 py-0.5 rounded text-[11px] font-bold uppercase {{ $rent->payment_status === 'paid' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-amber-500/20 text-amber-400 border border-amber-500/30' }}">
                            {{ $rent->payment_status === 'paid' ? 'LUNAS' : 'MENUNGGU PEMBAYARAN' }}
                        </span>
                    </div>
                    @if($rent->notes)
                        <div>
                            <span class="text-slate-400">Catatan Khusus:</span>
                            <span class="text-slate-300 italic block">{{ $rent->notes }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Gear Table -->
            <div class="py-8 border-b border-slate-800">
                <span class="text-slate-400 text-xs font-semibold uppercase tracking-wider block mb-4">Rincian Peralatan</span>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-800 text-slate-400">
                                <th class="pb-3 font-semibold">Nama Alat / Kamera</th>
                                <th class="pb-3 font-semibold">Tarif Harian</th>
                                <th class="pb-3 font-semibold">Durasi</th>
                                <th class="pb-3 font-semibold text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60">
                            <tr>
                                <td class="py-4">
                                    <div class="font-bold text-white text-sm">{{ $rent->product->name }}</div>
                                    <div class="text-slate-400 text-[11px] mt-0.5">
                                        Kategori: {{ $rent->product->category?->name ?? 'Gear' }} | Brand: {{ $rent->product->brand }}
                                    </div>
                                    <div class="text-emerald-400 text-[11px] mt-0.5">
                                        + Free 2x Baterai, Charger, Tas & SD Card
                                    </div>
                                </td>
                                <td class="py-4 text-slate-300 font-medium">
                                    {{ $rent->formatted_price_per_day }}
                                </td>
                                <td class="py-4 text-slate-300 font-medium">
                                    {{ $rent->duration_days }} Hari
                                </td>
                                <td class="py-4 text-right font-bold text-white text-sm">
                                    {{ $rent->formatted_total }}
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="pt-6 text-right text-slate-400 font-medium">Total Tagihan Sewa:</td>
                                <td class="pt-6 text-right text-xl font-extrabold text-amber-400">{{ $rent->formatted_total }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Petunjuk Pengambilan & Info Rekening (No-Print styled) -->
            <div class="pt-8 grid grid-cols-1 md:grid-cols-2 gap-6 text-xs text-slate-400">
                <div class="p-4 rounded-2xl bg-slate-950/70 border border-slate-800 space-y-2">
                    <span class="font-bold text-white block">📍 Petunjuk Pengambilan Unit:</span>
                    <p class="leading-relaxed">
                        Silakan bawa kartu identitas fisik asli (<strong class="text-amber-400">{{ $rent->guarantee_type }}</strong>) ke Outlet LensRent di Jl. Magelang, Sleman, D.I. Yogyakarta, atau konfirmasi via WhatsApp untuk pengiriman instan.
                    </p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-950/70 border border-slate-800 space-y-2">
                    <span class="font-bold text-white block">💳 Rekening Pembayaran Resmi:</span>
                    <p class="leading-relaxed">
                        Bank BCA: <strong>8105-992-110</strong> a.n. PT LensRent Visual Indonesia<br>
                        Bank Mandiri: <strong>131-00-8829910-1</strong><br>
                        Kirimkan bukti transfer ke WhatsApp admin kami.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
