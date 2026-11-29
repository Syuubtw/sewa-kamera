@extends('layouts.app')

@section('title', $product->name . ' - Spesifikasi & Tarif Sewa | LensRent')

@section('content')
<div class="py-10 bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumbs -->
        <nav class="flex items-center gap-2 text-xs text-slate-400 mb-8">
            <a href="{{ route('home') }}" class="hover:text-amber-400 transition-colors">Beranda</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            <a href="{{ route('catalog.index') }}" class="hover:text-amber-400 transition-colors">Katalog</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            <span class="text-amber-400 font-medium">{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Left Column: Camera Images & Technical Details (7 cols) -->
            <div class="lg:col-span-7 space-y-8">
                <!-- Main Image Preview Card -->
                <div class="relative rounded-3xl overflow-hidden bg-slate-900 border border-slate-800 shadow-2xl">
                    <div class="h-80 sm:h-96 w-full bg-slate-950 flex items-center justify-center p-4">
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="max-h-full max-w-full object-contain rounded-xl">
                    </div>
                    <div class="p-6 bg-slate-900/95 border-t border-slate-800 flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-500/20 text-amber-400 border border-amber-500/30">
                                {{ $product->brand }}
                            </span>
                            @if($product->category)
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-800 text-slate-300 border border-slate-700">
                                    {{ $product->category->name }}
                                </span>
                            @endif
                        </div>
                        <div class="flex items-center gap-1.5 text-xs font-semibold {{ $product->is_available ? 'text-emerald-400' : 'text-rose-400' }}">
                            <span class="w-2 h-2 rounded-full {{ $product->is_available ? 'bg-emerald-400' : 'bg-rose-400' }}"></span>
                            <span>{{ $product->is_available ? 'Ready ' . $product->stock . ' Unit di Outlet Sleman' : 'Unit Sedang Disewa Penuh' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Description & Overview -->
                <div class="rounded-3xl bg-slate-900 border border-slate-800 p-6 sm:p-8 space-y-4">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <i data-lucide="info" class="w-5 h-5 text-amber-400"></i>
                        Deskripsi & Gambaran Unit
                    </h2>
                    <p class="text-slate-300 text-sm leading-relaxed whitespace-pre-line">
                        {{ $product->description }}
                    </p>
                </div>

                <!-- Technical Specs Table -->
                <div class="rounded-3xl bg-slate-900 border border-slate-800 p-6 sm:p-8 space-y-4">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <i data-lucide="sliders" class="w-5 h-5 text-amber-400"></i>
                        Spesifikasi Teknis
                    </h2>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        @if($product->sensor)
                            <div class="p-3.5 rounded-2xl bg-slate-800/60 border border-slate-700/50">
                                <span class="text-xs text-slate-400 block font-medium">Sensor Kamera</span>
                                <span class="text-sm font-semibold text-white mt-0.5 block">{{ $product->sensor }}</span>
                            </div>
                        @endif

                        @if($product->video_resolution)
                            <div class="p-3.5 rounded-2xl bg-slate-800/60 border border-slate-700/50">
                                <span class="text-xs text-slate-400 block font-medium">Resolusi Rekaman Video</span>
                                <span class="text-sm font-semibold text-white mt-0.5 block">{{ $product->video_resolution }}</span>
                            </div>
                        @endif

                        @if($product->mount)
                            <div class="p-3.5 rounded-2xl bg-slate-800/60 border border-slate-700/50">
                                <span class="text-xs text-slate-400 block font-medium">Tipe Mount Lensa</span>
                                <span class="text-sm font-semibold text-white mt-0.5 block">{{ $product->mount }}</span>
                            </div>
                        @endif

                        <div class="p-3.5 rounded-2xl bg-slate-800/60 border border-slate-700/50">
                            <span class="text-xs text-slate-400 block font-medium">Rating Pengguna</span>
                            <span class="text-sm font-semibold text-amber-400 mt-0.5 flex items-center gap-1">
                                <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                                {{ number_format($product->rating, 1) }} / 5.0 (Review Terverifikasi)
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Kelengkapan Paket Sewa -->
                <div class="rounded-3xl bg-slate-900 border border-slate-800 p-6 sm:p-8 space-y-4">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <i data-lucide="package-check" class="w-5 h-5 text-emerald-400"></i>
                        Kelengkapan Paket (Free Bundling)
                    </h2>
                    <p class="text-xs text-slate-400">Semua item berikut sudah termasuk dalam biaya sewa harian tanpa biaya tersembunyi:</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                        @if($product->includes && is_array($product->includes))
                            @foreach($product->includes as $inc)
                                <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-800/40 border border-slate-700/40 text-xs text-slate-200">
                                    <i data-lucide="check-circle" class="w-4 h-4 text-emerald-400 shrink-0"></i>
                                    <span>{{ $inc }}</span>
                                </div>
                            @endforeach
                        @else
                            <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-800/40 border border-slate-700/40 text-xs text-slate-200">
                                <i data-lucide="check-circle" class="w-4 h-4 text-emerald-400 shrink-0"></i>
                                <span>2x Baterai Original, Dual Slot Charger, SD Card 128GB, Padded Bag</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column: Interactive Booking Calculator Card (5 cols) -->
            <div class="lg:col-span-5">
                <div class="sticky top-28 space-y-6">
                    <div x-data="{ 
                            dailyRate: {{ $product->daily_price }},
                            deposit: {{ $product->deposit_price }},
                            days: 1,
                            startDate: '{{ date('Y-m-d') }}',
                            calculateTotal() {
                                return this.days * this.dailyRate;
                            },
                            formatRupiah(val) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
                            }
                        }"
                        class="rounded-3xl bg-slate-900 border border-amber-500/30 p-6 sm:p-8 shadow-2xl relative overflow-hidden">
                        
                        <!-- Glow highlight -->
                        <div class="absolute -top-24 -right-24 w-48 h-48 bg-amber-500/10 blur-3xl rounded-full"></div>

                        <div class="space-y-4">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Tarif Resmi</span>
                                <div class="flex items-baseline gap-2 mt-1">
                                    <span class="text-3xl font-extrabold text-white" x-text="formatRupiah(dailyRate)">
                                        {{ $product->formatted_price }}
                                    </span>
                                    <span class="text-xs text-slate-400">/ 24 jam (1 hari)</span>
                                </div>
                            </div>

                            <hr class="border-slate-800">

                            <!-- Interactive Simulation Form -->
                            <div class="space-y-4 pt-1">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Tanggal Mulai Sewa</label>
                                    <input type="date" x-model="startDate" min="{{ date('Y-m-d') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-white text-sm focus:outline-none focus:border-amber-400">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Durasi Sewa</label>
                                    <div class="grid grid-cols-4 gap-2">
                                        <button type="button" @click="days = 1" :class="days == 1 ? 'bg-amber-500 text-slate-950 font-bold border-amber-500' : 'bg-slate-800 text-slate-300 border-slate-700'" class="py-2 rounded-xl text-xs border transition-all">
                                            1 Hari
                                        </button>
                                        <button type="button" @click="days = 2" :class="days == 2 ? 'bg-amber-500 text-slate-950 font-bold border-amber-500' : 'bg-slate-800 text-slate-300 border-slate-700'" class="py-2 rounded-xl text-xs border transition-all">
                                            2 Hari
                                        </button>
                                        <button type="button" @click="days = 3" :class="days == 3 ? 'bg-amber-500 text-slate-950 font-bold border-amber-500' : 'bg-slate-800 text-slate-300 border-slate-700'" class="py-2 rounded-xl text-xs border transition-all">
                                            3 Hari
                                        </button>
                                        <button type="button" @click="days = 7" :class="days == 7 ? 'bg-amber-500 text-slate-950 font-bold border-amber-500' : 'bg-slate-800 text-slate-300 border-slate-700'" class="py-2 rounded-xl text-xs border transition-all">
                                            7 Hari
                                        </button>
                                    </div>
                                </div>

                                <!-- Cost breakdown box -->
                                <div class="p-4 rounded-2xl bg-slate-950/80 border border-slate-800 space-y-2.5 text-xs">
                                    <div class="flex justify-between text-slate-400">
                                        <span>Biaya Sewa (<span x-text="days">1</span> hari x <span x-text="formatRupiah(dailyRate)"></span>)</span>
                                        <span class="text-white font-medium" x-text="formatRupiah(calculateTotal())"></span>
                                    </div>
                                    <div class="flex justify-between text-slate-400">
                                        <span>Jaminan Uang Tunai / Deposit</span>
                                        <span class="text-emerald-400 font-medium">Bebas Jaminan Tunai (Cukup KTP Asli)</span>
                                    </div>
                                    <div class="flex justify-between text-slate-400">
                                        <span>Kelengkapan & Baterai Cadangan</span>
                                        <span class="text-emerald-400 font-medium">FREE (Rp 0)</span>
                                    </div>
                                    <hr class="border-slate-800">
                                    <div class="flex justify-between items-center text-sm font-bold text-white pt-1">
                                        <span>Estimasi Total Sewa</span>
                                        <span class="text-lg text-amber-400 font-extrabold" x-text="formatRupiah(calculateTotal())"></span>
                                    </div>
                                </div>

                                <!-- Direct Action CTA Button -->
                                <a :href="'{{ route('rental.create') }}?product_id={{ $product->id }}&days=' + days + '&start=' + startDate" class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-amber-500 to-amber-400 hover:from-amber-400 hover:to-amber-300 text-slate-950 font-extrabold text-sm flex items-center justify-center gap-2 shadow-xl shadow-amber-500/20 transition-all">
                                    <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                                    <span>Lanjut Isi Formulir Sewa</span>
                                </a>

                                <a href="https://wa.me/6281234567890?text=Halo%20LensRent,%20saya%20ingin%20tanya%20ketersediaan%20{{ urlencode($product->name) }}" target="_blank" class="w-full py-3 px-4 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-semibold text-xs flex items-center justify-center gap-2 transition-all">
                                    <i data-lucide="message-circle" class="w-4 h-4 text-emerald-400"></i>
                                    <span>Tanya Admin via WhatsApp</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Outlet Location & Fast Pickup Box -->
                    <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800 text-xs text-slate-300 space-y-2.5">
                        <div class="flex items-center gap-2 text-white font-semibold">
                            <i data-lucide="map-pin" class="w-4 h-4 text-amber-400"></i>
                            <span>Lokasi Pengambilan Unit</span>
                        </div>
                        <p class="text-slate-400 leading-relaxed">
                            Outlet LensRent Yogyakarta: Jl. Magelang, Sleman, D.I. Yogyakarta. Tersedia juga layanan kurir instan (GoSend/GrabExpress) se-DIY & sekitarnya.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Gear Section -->
        @if($relatedProducts->count() > 0)
            <div class="mt-20 pt-12 border-t border-slate-800">
                <h3 class="text-2xl font-bold text-white mb-6">Peralatan Terkait Lainnya</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $rel)
                        <a href="{{ route('catalog.show', $rel->slug) }}" class="group p-4 rounded-2xl bg-slate-900 border border-slate-800 hover:border-slate-700 transition-all flex flex-col justify-between">
                            <div>
                                <div class="h-36 rounded-xl overflow-hidden bg-slate-950 mb-3">
                                    <img src="{{ $rel->image }}" alt="{{ $rel->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                                </div>
                                <h4 class="font-bold text-sm text-white group-hover:text-amber-400 transition-colors line-clamp-1">{{ $rel->name }}</h4>
                                <span class="text-xs text-slate-400">{{ $rel->brand }}</span>
                            </div>
                            <div class="mt-3 pt-2 border-t border-slate-800/80 flex items-center justify-between text-xs">
                                <span class="text-amber-400 font-extrabold">{{ $rel->formatted_price }}/hari</span>
                                <span class="text-slate-400 group-hover:text-white flex items-center gap-1">Detail <i data-lucide="arrow-right" class="w-3 h-3"></i></span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
