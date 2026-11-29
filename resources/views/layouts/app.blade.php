<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LensRent - Rental Kamera & Lensa Profesional')</title>
    <meta name="description" content="Sewa kamera Sony, Canon, Fujifilm, lensa G-Master, cinema gear, dan drone di Sleman & Yogyakarta. Unit bersih, bergaransi, free baterai & memory card.">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#fffbeb',
                            100: '#fef3c7',
                            500: '#f59e0b',
                            600: '#d97706',
                            700: '#b45309',
                        },
                        dark: {
                            900: '#090d16',
                            800: '#0f172a',
                            700: '#1e293b',
                            600: '#334155',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.5/dist/cdn.min.js"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        [x-cloak] { display: none !important; }
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; color: black !important; }
            .print-only { display: block !important; }
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 font-sans min-h-screen flex flex-col antialiased selection:bg-amber-500 selection:text-slate-950">

    <!-- Navigation Header -->
    <header x-data="{ mobileMenuOpen: false, scrolled: false }" 
            @scroll.window="scrolled = (window.pageYOffset > 20)"
            :class="scrolled ? 'bg-slate-950/90 backdrop-blur-md border-b border-slate-800 shadow-xl' : 'bg-transparent border-b border-slate-800/50'"
            class="sticky top-0 z-50 transition-all duration-300 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-amber-500 to-amber-300 flex items-center justify-center text-slate-950 shadow-lg shadow-amber-500/20 group-hover:scale-105 transition-transform duration-300">
                        <i data-lucide="camera" class="w-6 h-6 stroke-[2.5]"></i>
                    </div>
                    <div>
                        <span class="text-xl font-bold tracking-tight text-white flex items-center gap-1">
                            Lens<span class="text-amber-400">Rent</span>
                        </span>
                        <span class="text-[10px] tracking-widest text-slate-400 uppercase font-semibold block -mt-1">Pro Gear Rental</span>
                    </div>
                </a>

                <!-- Desktop Nav Links -->
                <nav class="hidden md:flex items-center gap-8">
                    <a href="{{ route('home') }}" class="text-sm font-medium {{ request()->routeIs('home') ? 'text-amber-400 font-semibold' : 'text-slate-300 hover:text-white' }} transition-colors">
                        Beranda
                    </a>
                    <a href="{{ route('catalog.index') }}" class="text-sm font-medium {{ request()->routeIs('catalog.*') ? 'text-amber-400 font-semibold' : 'text-slate-300 hover:text-white' }} transition-colors">
                        Katalog Kamera & Lensa
                    </a>
                    <a href="{{ route('rental.track') }}" class="text-sm font-medium {{ request()->routeIs('rental.track') ? 'text-amber-400 font-semibold' : 'text-slate-300 hover:text-white' }} transition-colors">
                        Lacak Status Booking
                    </a>
                    <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-800/80 text-slate-300 border border-slate-700 hover:bg-slate-700 hover:text-amber-400 transition-colors flex items-center gap-1.5">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5 text-amber-400"></i> Admin Panel
                    </a>
                </nav>

                <!-- Action Button -->
                <div class="hidden md:flex items-center gap-4">
                    <a href="{{ route('rental.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-amber-500 to-amber-400 text-slate-950 font-bold text-sm shadow-lg shadow-amber-500/20 hover:from-amber-400 hover:to-amber-300 hover:shadow-amber-500/30 transition-all duration-200">
                        <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                        <span>Sewa Sekarang</span>
                    </a>
                </div>

                <!-- Mobile Menu Toggle Button -->
                <div class="flex md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="p-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 focus:outline-none">
                        <i x-show="!mobileMenuOpen" data-lucide="menu" class="w-6 h-6"></i>
                        <i x-show="mobileMenuOpen" data-lucide="x" class="w-6 h-6"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div x-show="mobileMenuOpen" x-cloak class="md:hidden bg-slate-900 border-b border-slate-800 px-4 pt-3 pb-6 space-y-3">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('home') ? 'bg-amber-500/10 text-amber-400' : 'text-slate-300 hover:bg-slate-800' }}">
                Beranda
            </a>
            <a href="{{ route('catalog.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('catalog.*') ? 'bg-amber-500/10 text-amber-400' : 'text-slate-300 hover:bg-slate-800' }}">
                Katalog Kamera & Lensa
            </a>
            <a href="{{ route('rental.track') }}" class="block px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('rental.track') ? 'bg-amber-500/10 text-amber-400' : 'text-slate-300 hover:bg-slate-800' }}">
                Lacak Status Booking
            </a>
            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-slate-300 hover:bg-slate-800">
                Admin Dashboard
            </a>
            <div class="pt-2">
                <a href="{{ route('rental.create') }}" class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-amber-500 text-slate-950 font-bold text-center">
                    <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                    <span>Sewa Sekarang</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Flash Alert Notifications -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full no-print">
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" class="p-4 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 flex items-start justify-between shadow-lg">
                <div class="flex items-center gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-400 shrink-0"></i>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
                <button @click="show = false" class="text-emerald-400 hover:text-emerald-200">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div x-data="{ show: true }" x-show="show" class="p-4 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-300 shadow-lg">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <i data-lucide="alert-circle" class="w-5 h-5 text-rose-400 shrink-0"></i>
                        <span class="font-semibold text-sm">Mohon periksa kesalahan input berikut:</span>
                    </div>
                    <button @click="show = false" class="text-rose-400 hover:text-rose-200">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
                <ul class="list-disc list-inside text-xs space-y-1 text-rose-200">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Main Body Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Professional Footer -->
    <footer class="bg-slate-900 border-t border-slate-800 text-slate-400 pt-16 pb-12 mt-20 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
                <!-- Col 1: About -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-500 flex items-center justify-center text-slate-950 font-bold">
                            <i data-lucide="camera" class="w-5 h-5 stroke-[2.5]"></i>
                        </div>
                        <span class="text-xl font-bold tracking-tight text-white">Lens<span class="text-amber-400">Rent</span></span>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Penyedia rental kamera mirrorless, lensa premium, kamera bioskop, dan perlengkapan produksi visual terlengkap dengan unit steril dan siap pakai.
                    </p>
                    <div class="flex items-center gap-3 text-slate-400">
                        <span class="inline-flex items-center gap-1.5 text-xs text-emerald-400 bg-emerald-500/10 px-3 py-1 rounded-full border border-emerald-500/20">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> Buka Setiap Hari (08.00 - 21.00 WIB)
                        </span>
                    </div>
                </div>

                <!-- Col 2: Quick Links -->
                <div>
                    <h3 class="text-white text-sm font-semibold uppercase tracking-wider mb-4">Navigasi Cepat</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-amber-400 transition-colors">Beranda Utama</a></li>
                        <li><a href="{{ route('catalog.index') }}" class="hover:text-amber-400 transition-colors">Katalog Kamera & Lensa</a></li>
                        <li><a href="{{ route('rental.create') }}" class="hover:text-amber-400 transition-colors">Formulir Booking Sewa</a></li>
                        <li><a href="{{ route('rental.track') }}" class="hover:text-amber-400 transition-colors">Lacak Pesanan Saya</a></li>
                        <li><a href="{{ route('admin.dashboard') }}" class="hover:text-amber-400 transition-colors">Portal Admin</a></li>
                    </ul>
                </div>

                <!-- Col 3: Brand Partner -->
                <div>
                    <h3 class="text-white text-sm font-semibold uppercase tracking-wider mb-4">Merek Kamera</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('catalog.index', ['brand' => 'Sony']) }}" class="hover:text-amber-400 transition-colors">Sony Alpha & Cinema</a></li>
                        <li><a href="{{ route('catalog.index', ['brand' => 'Canon']) }}" class="hover:text-amber-400 transition-colors">Canon EOS R Series</a></li>
                        <li><a href="{{ route('catalog.index', ['brand' => 'Fujifilm']) }}" class="hover:text-amber-400 transition-colors">Fujifilm X & GFX System</a></li>
                        <li><a href="{{ route('catalog.index', ['brand' => 'DJI']) }}" class="hover:text-amber-400 transition-colors">DJI Drone & Gimbal Ronin</a></li>
                        <li><a href="{{ route('catalog.index', ['brand' => 'Blackmagic']) }}" class="hover:text-amber-400 transition-colors">Blackmagic Cinema 6K</a></li>
                    </ul>
                </div>

                <!-- Col 4: Location & Contacts -->
                <div>
                    <h3 class="text-white text-sm font-semibold uppercase tracking-wider mb-4">Hubungi Kami</h3>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-start gap-3">
                            <i data-lucide="map-pin" class="w-5 h-5 text-amber-400 shrink-0 mt-0.5"></i>
                            <span>Jl. Magelang, Sleman, D.I. Yogyakarta</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i data-lucide="phone" class="w-5 h-5 text-amber-400 shrink-0"></i>
                            <span>+62 812-3456-7890 (WhatsApp)</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i data-lucide="mail" class="w-5 h-5 text-amber-400 shrink-0"></i>
                            <span>andirifki2107@gmail.com</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Copyright -->
            <div class="pt-8 border-t border-slate-800 text-xs text-slate-500 flex flex-col sm:flex-row justify-between items-center gap-4">
                <p>&copy; {{ date('Y') }} LensRent Indonesia. Hak Cipta Dilindungi.</p>
                <div class="flex gap-6">
                    <span class="hover:text-slate-400">Syarat & Ketentuan Sewa</span>
                    <span class="hover:text-slate-400">Kebijakan Privasi</span>
                    <span class="text-amber-400 font-medium">Jaminan Kamera 100% Original & Bersih</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Init Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>
    @stack('scripts')
</body>
</html>
