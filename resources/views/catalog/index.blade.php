@extends('layouts.app')

@section('title', 'Katalog Kamera, Lensa & Cinema Gear - LensRent')

@section('content')
<div class="py-12 bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-10 text-center sm:text-left">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Pilihan Terlengkap</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-white mt-1">Katalog Kamera & Equipment</h1>
            <p class="text-sm text-slate-400 mt-2 max-w-2xl">
                Temukan kamera mirrorless, cinema gear, drone, dan lensa berkualitas tinggi dengan tarif terjangkau. Semua unit bersih dan siap pakai.
            </p>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="rounded-3xl bg-slate-900 border border-slate-800 p-6 mb-10 shadow-lg">
            <form action="{{ route('catalog.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                    <!-- Search Input -->
                    <div class="md:col-span-4 relative">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kamera, brand (Sony, Canon)..." class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-white text-sm focus:outline-none focus:border-amber-400">
                    </div>

                    <!-- Category Filter -->
                    <div class="md:col-span-3">
                        <select name="category" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-white text-sm focus:outline-none focus:border-amber-400">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>
                                    {{ $cat->name }} ({{ $cat->products_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Brand Filter -->
                    <div class="md:col-span-2">
                        <select name="brand" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-white text-sm focus:outline-none focus:border-amber-400">
                            <option value="">Semua Brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand }}" {{ request('brand') == $brand ? 'selected' : '' }}>
                                    {{ $brand }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Sort -->
                    <div class="md:col-span-2">
                        <select name="sort" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-white text-sm focus:outline-none focus:border-amber-400">
                            <option value="featured" {{ request('sort') == 'featured' ? 'selected' : '' }}>Paling Populer</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga: Terendah</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga: Tertinggi</option>
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Paling Baru</option>
                        </select>
                    </div>

                    <!-- Submit / Reset -->
                    <div class="md:col-span-1 flex gap-2">
                        <button type="submit" class="w-full py-2.5 px-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm flex items-center justify-center transition-colors" title="Terapkan Filter">
                            <i data-lucide="filter" class="w-4 h-4"></i>
                        </button>
                        @if(request()->hasAny(['search', 'category', 'brand', 'sort']))
                            <a href="{{ route('catalog.index') }}" class="py-2.5 px-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-sm flex items-center justify-center transition-colors" title="Reset Filter">
                                <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- Product Cards Grid -->
        @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($products as $item)
                    <div class="group rounded-3xl bg-slate-900 border border-slate-800 hover:border-slate-700 p-4 transition-all duration-300 flex flex-col justify-between hover:shadow-2xl hover:shadow-black">
                        <div>
                            <!-- Gear Image Container -->
                            <div class="relative h-48 rounded-2xl overflow-hidden bg-slate-950 mb-3">
                                <img src="{{ $item->image }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                
                                <div class="absolute top-2.5 left-2.5 flex gap-1">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-950/80 backdrop-blur-md text-amber-400 border border-slate-700">
                                        {{ $item->brand }}
                                    </span>
                                </div>

                                <div class="absolute top-2.5 right-2.5">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold flex items-center gap-1 {{ $item->is_available ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-rose-500/20 text-rose-400 border border-rose-500/30' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $item->is_available ? 'bg-emerald-400' : 'bg-rose-400' }}"></span>
                                        {{ $item->is_available ? 'Ready ' . $item->stock : 'Sewa Penuh' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Title & Category -->
                            <div class="text-[11px] text-amber-400/90 font-semibold tracking-wide uppercase">
                                {{ $item->category?->name ?? 'Gear' }}
                            </div>

                            <h3 class="text-base font-bold text-white group-hover:text-amber-400 transition-colors line-clamp-1 mt-0.5">
                                <a href="{{ route('catalog.show', $item->slug) }}">
                                    {{ $item->name }}
                                </a>
                            </h3>

                            <p class="text-xs text-slate-400 mt-1 line-clamp-2 leading-relaxed">
                                {{ $item->description }}
                            </p>

                            <!-- Specs Pills -->
                            <div class="mt-3 flex flex-wrap gap-1 text-[10px] text-slate-300">
                                @if($item->sensor)
                                    <span class="px-1.5 py-0.5 rounded bg-slate-800 border border-slate-700/50">
                                        {{ Str::limit($item->sensor, 20) }}
                                    </span>
                                @endif
                                @if($item->mount)
                                    <span class="px-1.5 py-0.5 rounded bg-slate-800 border border-slate-700/50">
                                        {{ $item->mount }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="mt-4 pt-3 border-t border-slate-800 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] text-slate-400 block font-medium">Tarif / Hari</span>
                                <span class="text-base font-extrabold text-white">
                                    {{ $item->formatted_price }}
                                </span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <a href="{{ route('catalog.show', $item->slug) }}" class="p-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 transition-colors" title="Lihat Detail">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                <a href="{{ route('rental.create', ['product_id' => $item->id]) }}" class="px-3 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs flex items-center gap-1 transition-colors">
                                    <span>Sewa</span>
                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $products->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-16 bg-slate-900 rounded-3xl border border-slate-800">
                <i data-lucide="camera-off" class="w-12 h-12 text-slate-600 mx-auto mb-3"></i>
                <h3 class="text-lg font-bold text-white">Tidak ada kamera atau gear yang sesuai</h3>
                <p class="text-sm text-slate-400 mt-1 max-w-sm mx-auto">
                    Coba ganti kata kunci pencarian atau reset filter kategori/merek Anda.
                </p>
                <a href="{{ route('catalog.index') }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-800 text-amber-400 text-xs font-semibold hover:bg-slate-700">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    <span>Tampilkan Semua Unit</span>
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
