@extends('layouts.app')

@section('title', 'LensRent - Rental Kamera & Lensa Profesional No. 1')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden pt-12 pb-24 lg:pt-20 lg:pb-32">
    <!-- Glow Background Effects -->
    <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-amber-500/10 blur-[130px] rounded-full pointer-events-none"></div>
    <div class="absolute top-1/3 right-10 w-[400px] h-[400px] bg-indigo-500/10 blur-[120px] rounded-full pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Hero Content -->
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-300 text-xs font-semibold">
                    <span class="flex h-2 w-2 rounded-full bg-amber-400 animate-ping"></span>
                    <span>Ready Unit 2026: Sony A7 IV, FX3, Canon R6 II, DJI Mini 4</span>
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white tracking-tight leading-[1.15]">
                    Abadikan Setiap Momen dengan <span class="bg-gradient-to-r from-amber-400 via-amber-300 to-amber-500 bg-clip-text text-transparent">Kamera & Lensa Terbaik</span>
                </h1>

                <p class="text-base sm:text-lg text-slate-300 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                    Sewa kamera mirrorless, lensa premium G-Master / L-Series, drone 4K, dan cinema gear untuk kebutuhan wedding, komersial, film pendek, atau liburan. Unit steril, terkalibrasi, & siap syuting.
                </p>

                <!-- CTA Action Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-2">
                    <a href="{{ route('catalog.index') }}" class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-gradient-to-r from-amber-500 to-amber-400 text-slate-950 font-bold text-sm shadow-xl shadow-amber-500/25 hover:from-amber-400 hover:to-amber-300 hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                        <i data-lucide="grid" class="w-4 h-4"></i>
                        <span>Eksplor Katalog Kamera</span>
                    </a>
                    <a href="{{ route('rental.create') }}" class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-slate-900 border border-slate-700 text-white font-semibold text-sm hover:bg-slate-800 hover:border-slate-600 transition-all flex items-center justify-center gap-2">
                        <i data-lucide="zap" class="w-4 h-4 text-amber-400"></i>
                        <span>Booking Cepat Online</span>
                    </a>
                </div>

                <!-- Trust Points -->
                <div class="pt-6 grid grid-cols-2 sm:grid-cols-4 gap-4 border-t border-slate-800/80">
                    <div>
                        <div class="text-2xl font-extrabold text-white">{{ $stats['total_rentals'] }}</div>
                        <div class="text-xs text-slate-400">Penyewaan Sukses</div>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-white">{{ $stats['total_gear'] }}</div>
                        <div class="text-xs text-slate-400">Gear Siap Pakai</div>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-amber-400">{{ $stats['customer_rating'] }}</div>
                        <div class="text-xs text-slate-400">Kepuasan User</div>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-emerald-400">{{ $stats['on_time_guarantee'] }}</div>
                        <div class="text-xs text-slate-400">Garansi Unit Pengganti</div>
                    </div>
                </div>
            </div>

            <!-- Right Hero Visual Card -->
            <div class="lg:col-span-5 relative">
                <div class="relative mx-auto max-w-md lg:max-w-none">
                    <!-- Glassmorphism Card Frame -->
                    <div class="relative rounded-3xl bg-gradient-to-b from-slate-800/80 to-slate-900/90 p-4 border border-slate-700/80 shadow-2xl backdrop-blur-xl">
                        <div class="relative h-72 sm:h-80 rounded-2xl overflow-hidden bg-slate-950">
                            <img src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=800&q=80" alt="Sony A7 IV" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent"></div>
                            
                            <!-- Overlay Badges -->
                            <div class="absolute top-4 left-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-500 text-slate-950 uppercase tracking-wider">
                                    Paling Populer
                                </span>
                            </div>

                            <div class="absolute bottom-4 left-4 right-4 flex items-end justify-between">
                                <div>
                                    <div class="text-xs text-amber-400 font-semibold tracking-wider uppercase">Mirrorless Full-Frame</div>
                                    <h3 class="text-xl font-bold text-white">Sony Alpha A7 IV Body</h3>
                                    <p class="text-xs text-slate-300">Free 2x Baterai + Charger + SD Card 128GB</p>
                                </div>
                                <div class="text-right">
                                    <span class="text-xs text-slate-400 block">Tarif Sewa</span>
                                    <span class="text-lg font-extrabold text-white">Rp 350.000<span class="text-xs font-normal text-slate-400">/hari</span></span>
                                </div>
                            </div>
                        </div>

                        <!-- Mini Feature Highlights below Hero card -->
                        <div class="mt-4 grid grid-cols-3 gap-2 text-center">
                            <div class="p-2.5 rounded-xl bg-slate-800/50 border border-slate-700/50">
                                <i data-lucide="battery-charging" class="w-4 h-4 text-amber-400 mx-auto mb-1"></i>
                                <span class="text-[11px] font-medium text-slate-300 block">Baterai 100%</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-slate-800/50 border border-slate-700/50">
                                <i data-lucide="sparkles" class="w-4 h-4 text-amber-400 mx-auto mb-1"></i>
                                <span class="text-[11px] font-medium text-slate-300 block">Sensor Bersih</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-slate-800/50 border border-slate-700/50">
                                <i data-lucide="clock" class="w-4 h-4 text-amber-400 mx-auto mb-1"></i>
                                <span class="text-[11px] font-medium text-slate-300 block">Proses 10 Menit</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Category Pills Section -->
<section class="py-8 border-y border-slate-800/80 bg-slate-900/40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold tracking-wider text-slate-400 uppercase">Kategori Alat & Kamera</h2>
            <a href="{{ route('catalog.index') }}" class="text-xs font-medium text-amber-400 hover:text-amber-300 flex items-center gap-1">
                Lihat Semua <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
            @foreach($categories as $cat)
                <a href="{{ route('catalog.index', ['category' => $cat->slug]) }}" class="group p-4 rounded-2xl bg-slate-900/80 border border-slate-800 hover:border-amber-500/50 hover:bg-slate-800/80 transition-all duration-200 flex flex-col justify-between">
                    <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center mb-3 group-hover:scale-110 group-hover:bg-amber-500 group-hover:text-slate-950 transition-all">
                        <i data-lucide="{{ $cat->icon ?? 'camera' }}" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-white group-hover:text-amber-400 transition-colors">{{ $cat->name }}</h4>
                        <span class="text-xs text-slate-400">{{ $cat->products_count }} Unit Tersedia</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Cameras Section -->
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-amber-400 mb-2">Katalog Pilihan</div>
                <h2 class="text-3xl font-extrabold text-white">Kamera & Lensa Unggulan</h2>
                <p class="text-sm text-slate-400 mt-1">Pilihan gear terlaris yang siap disewa hari ini tanpa antre.</p>
            </div>
            <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-amber-400 hover:text-amber-300">
                <span>Lihat Seluruh Katalog</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredProducts as $item)
                <div class="group rounded-3xl bg-slate-900/90 border border-slate-800 hover:border-slate-700 p-4 transition-all duration-300 flex flex-col justify-between hover:shadow-xl hover:shadow-black/50">
                    <div>
                        <!-- Image Container -->
                        <div class="relative h-56 rounded-2xl overflow-hidden bg-slate-950 mb-4">
                            <img src="{{ $item->image }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            
                            <!-- Badges -->
                            <div class="absolute top-3 left-3 flex gap-1.5">
                                <span class="px-2.5 py-1 rounded-md text-[11px] font-bold bg-slate-950/80 backdrop-blur-md text-amber-400 border border-slate-700">
                                    {{ $item->brand }}
                                </span>
                                @if($item->category)
                                    <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-slate-900/80 backdrop-blur-md text-slate-300 border border-slate-800">
                                        {{ $item->category->name }}
                                    </span>
                                @endif
                            </div>

                            <div class="absolute top-3 right-3">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold flex items-center gap-1 {{ $item->is_available ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-rose-500/20 text-rose-400 border border-rose-500/30' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $item->is_available ? 'bg-emerald-400' : 'bg-rose-400' }}"></span>
                                    {{ $item->is_available ? 'Ready ' . $item->stock . ' Unit' : 'Habis' }}
                                </span>
                            </div>
                        </div>

                        <!-- Info -->
                        <h3 class="text-lg font-bold text-white group-hover:text-amber-400 transition-colors line-clamp-1">
                            <a href="{{ route('catalog.show', $item->slug) }}">
                                {{ $item->name }}
                            </a>
                        </h3>
                        
                        <p class="text-xs text-slate-400 mt-1 line-clamp-2 leading-relaxed">
                            {{ $item->description }}
                        </p>

                        <!-- Key Specs Pills -->
                        <div class="mt-4 flex flex-wrap gap-1.5 text-[11px] text-slate-300">
                            @if($item->sensor)
                                <span class="px-2 py-0.5 rounded bg-slate-800/80 border border-slate-700/50">
                                    {{ Str::limit($item->sensor, 24) }}
                                </span>
                            @endif
                            @if($item->video_resolution)
                                <span class="px-2 py-0.5 rounded bg-slate-800/80 border border-slate-700/50">
                                    {{ Str::limit($item->video_resolution, 22) }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Footer card with price and CTA -->
                    <div class="mt-6 pt-4 border-t border-slate-800/80 flex items-center justify-between">
                        <div>
                            <span class="text-[11px] text-slate-400 block font-medium">Harga Sewa / Hari</span>
                            <span class="text-lg font-extrabold text-white">
                                {{ $item->formatted_price }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('catalog.show', $item->slug) }}" class="p-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 transition-colors" title="Lihat Detail">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </a>
                            <a href="{{ route('rental.create', ['product_id' => $item->id]) }}" class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs flex items-center gap-1.5 transition-colors shadow-md shadow-amber-500/20">
                                <span>Sewa</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 4 Steps Rental Workflow -->
<section class="py-20 bg-slate-900/50 border-y border-slate-800/80 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="text-xs font-bold tracking-wider text-amber-400 uppercase">Sederhana & Cepat</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-white mt-2">Cara Sewa Kamera di LensRent</h2>
            <p class="text-sm text-slate-400 mt-2">Hanya perlu 4 langkah praktis tanpa ribet syarat berbelit.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Step 1 -->
            <div class="relative p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-400 flex items-center justify-center font-extrabold text-lg">
                    1
                </div>
                <h3 class="text-base font-bold text-white">Pilih Kamera & Durasi</h3>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Tentukan tipe kamera, lensa, dan aksesoris yang Anda butuhkan serta tanggal mulai dan durasi sewa.
                </p>
            </div>

            <!-- Step 2 -->
            <div class="relative p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-400 flex items-center justify-center font-extrabold text-lg">
                    2
                </div>
                <h3 class="text-base font-bold text-white">Isi Form Booking</h3>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Lengkapi identitas peminjam dan pilih jenis jaminan identitas (KTP Asli / SIM A/C / Paspor).
                </p>
            </div>

            <!-- Step 3 -->
            <div class="relative p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-400 flex items-center justify-center font-extrabold text-lg">
                    3
                </div>
                <h3 class="text-base font-bold text-white">Konfirmasi & Cek Fisik</h3>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Tim kami verifikasi booking via WhatsApp. Anda dapat cek fisik unit di outlet atau dikirim via kurir instan.
                </p>
            </div>

            <!-- Step 4 -->
            <div class="relative p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-400 flex items-center justify-center font-extrabold text-lg">
                    4
                </div>
                <h3 class="text-base font-bold text-white">Siap Syuting & Kembalikan</h3>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Gunakan kamera untuk karya terbaik Anda. Kembalikan tepat waktu dan jaminan Anda langsung kami serahkan kembali.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Value Propositions / Kenapa LensRent -->
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <span class="text-xs font-bold tracking-wider text-amber-400 uppercase">Standar Profesional</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white leading-tight">
                    Mengapa Videografer & Fotografer Percaya Pada LensRent?
                </h2>
                <p class="text-slate-300 text-sm leading-relaxed">
                    Kami memahami bahwa momen syuting tidak bisa diulang. Setiap gear yang keluar dari outlet kami telah melewati SOP inspeksi ketat 10 titik.
                </p>

                <div class="space-y-4 pt-2">
                    <div class="flex items-start gap-4">
                        <div class="w-9 h-9 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                            <i data-lucide="check" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h4 class="text-white font-bold text-sm">Sensor Terkalibrasi & Bebas Debu</h4>
                            <p class="text-xs text-slate-400 mt-0.5">Sensor kamera selalu dibersihkan dengan cairan pembersih khusus optical-grade sebelum diserahkan.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-9 h-9 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center shrink-0">
                            <i data-lucide="package-check" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h4 class="text-white font-bold text-sm">Paket Lengkap Siap Pakai</h4>
                            <p class="text-xs text-slate-400 mt-0.5">Semua sewa kamera include minimal 2 baterai original, charger dual slot, strap, dan SD card berkecepatan tinggi.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-9 h-9 rounded-xl bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 flex items-center justify-center shrink-0">
                            <i data-lucide="shield-alert" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h4 class="text-white font-bold text-sm">Garansi Unit Pengganti Darurat</h4>
                            <p class="text-xs text-slate-400 mt-0.5">Jika terjadi kendala teknis tak terduga di lapangan, kami siapkan unit pengganti segera.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-3xl bg-slate-900 border border-slate-800 p-8 space-y-6">
                <h3 class="text-xl font-bold text-white flex items-center gap-2">
                    <i data-lucide="help-circle" class="w-5 h-5 text-amber-400"></i>
                    Syarat & Dokumen Jaminan Sewa
                </h3>
                
                <div class="space-y-3 text-xs text-slate-300">
                    <div class="p-3.5 rounded-xl bg-slate-800/60 border border-slate-700/50">
                        <span class="font-bold text-amber-400 block mb-1">1. Identitas Asli yang Wajib Dititipkan</span>
                        Pilih salah satu: KTP Asli / SIM A atau C Asli / Paspor Asli / Kartu Mahasiswa Aktif + KK.
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-800/60 border border-slate-700/50">
                        <span class="font-bold text-amber-400 block mb-1">2. Kontak Aktif</span>
                        Memiliki akun WhatsApp aktif dan akun media sosial (Instagram/LinkedIn) yang valid untuk verifikasi identitas.
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-800/60 border border-slate-700/50">
                        <span class="font-bold text-amber-400 block mb-1">3. Cek Fisik Bersama</span>
                        Pengecekan fisik dan fungsi tombol/sensor bersama staf sebelum serah terima unit.
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-800">
                    <a href="{{ route('rental.create') }}" class="w-full py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm flex items-center justify-center gap-2 transition-all">
                        <i data-lucide="calendar-check" class="w-4 h-4"></i>
                        <span>Mulai Booking Sewa Sekarang</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Final Call to Action Banner -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-gradient-to-r from-amber-600 to-amber-500 p-8 sm:p-14 text-slate-950 relative overflow-hidden shadow-2xl">
            <div class="relative z-10 max-w-2xl space-y-4">
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                    Butuh Kamera Untuk Syuting Besok?
                </h2>
                <p class="text-slate-900/90 text-sm sm:text-base font-medium leading-relaxed">
                    Hubungi kami atau booking langsung secara online. Unit dapat diambil di outlet Jl. Magelang, Sleman atau dikirim melalui kurir instan se-DIY.
                </p>
                <div class="flex flex-wrap gap-4 pt-2">
                    <a href="{{ route('rental.create') }}" class="px-6 py-3 rounded-xl bg-slate-950 text-white font-bold text-sm hover:bg-slate-900 transition-colors">
                        Booking Sekarang
                    </a>
                    <a href="https://wa.me/6281234567890?text=Halo%20LensRent,%20saya%20ingin%20tanya%20sewa%20kamera" target="_blank" class="px-6 py-3 rounded-xl bg-white/30 backdrop-blur-md text-slate-950 font-bold text-sm hover:bg-white/40 transition-colors flex items-center gap-2">
                        <i data-lucide="message-circle" class="w-4 h-4"></i>
                        <span>Chat WhatsApp Admin</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
