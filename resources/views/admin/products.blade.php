@extends('layouts.app')

@section('title', 'Manajemen Katalog Kamera - LensRent Admin')

@section('content')
<div class="py-10 bg-slate-950" x-data="{ showAddModal: false, editModalOpen: false, editData: {} }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8 pb-6 border-b border-slate-800">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="text-xs text-amber-400 font-semibold flex items-center gap-1 mb-1">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Dashboard
                </a>
                <h1 class="text-3xl font-extrabold text-white">Inventaris Kamera & Alat</h1>
                <p class="text-xs text-slate-400 mt-1">Kelola daftar unit kamera, stok, status ketersediaan, dan tarif harian.</p>
            </div>
            <button @click="showAddModal = true" class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-bold flex items-center gap-2 transition-colors">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Kamera Baru</span>
            </button>
        </div>

        <!-- Table Card -->
        <div class="rounded-3xl bg-slate-900 border border-slate-800 overflow-hidden shadow-2xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-950/60 text-slate-400 border-b border-slate-800 uppercase tracking-wider text-[11px]">
                        <tr>
                            <th class="px-6 py-4">Foto & Nama Kamera</th>
                            <th class="px-6 py-4">Kategori & Brand</th>
                            <th class="px-6 py-4">Tarif Sewa</th>
                            <th class="px-6 py-4">Stok Unit</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($products as $p)
                            <tr class="hover:bg-slate-800/40 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $p->image }}" alt="{{ $p->name }}" class="w-12 h-12 rounded-xl object-cover bg-slate-950 shrink-0">
                                        <div>
                                            <a href="{{ route('catalog.show', $p->slug) }}" class="font-bold text-white hover:text-amber-400 block">
                                                {{ $p->name }}
                                            </a>
                                            <span class="text-[10px] text-slate-400">{{ Str::limit($p->sensor, 30) }}</span>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <span class="font-semibold text-white block">{{ $p->brand }}</span>
                                    <span class="text-[11px] text-slate-400">{{ $p->category?->name ?? '-' }}</span>
                                </td>

                                <td class="px-6 py-4 font-bold text-amber-400">
                                    {{ $p->formatted_price }}<span class="text-[10px] text-slate-500 font-normal">/hari</span>
                                </td>

                                <td class="px-6 py-4">
                                    <span class="font-bold text-white">{{ $p->stock }}</span> Unit
                                </td>

                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold {{ $p->is_available ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-rose-500/20 text-rose-400 border border-rose-500/30' }}">
                                        {{ $p->status === 'available' ? 'Tersedia' : ($p->status === 'rented' ? 'Disewa' : 'Perawatan') }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('catalog.show', $p->slug) }}" class="p-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300" title="Preview Katalog">
                                            <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                                        </a>
                                        <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus kamera ini dari inventaris?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 text-rose-400" title="Hapus">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                    Belum ada produk kamera. Klik tombol "Tambah Kamera Baru" di atas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-6 border-t border-slate-800">
                {{ $products->links() }}
            </div>
        </div>
    </div>

    <!-- Modal Tambah Kamera Baru -->
    <div x-show="showAddModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
        <div @click.away="showAddModal = false" class="rounded-3xl bg-slate-900 border border-slate-800 w-full max-w-2xl max-h-[90vh] overflow-y-auto p-6 sm:p-8 shadow-2xl space-y-6 text-slate-100">
            <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                <h3 class="text-xl font-bold text-white flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-5 h-5 text-amber-400"></i>
                    Tambah Kamera / Gear Baru
                </h3>
                <button @click="showAddModal = false" class="text-slate-400 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1.5">Nama Lengkap Kamera <span class="text-rose-400">*</span></label>
                        <input type="text" name="name" required placeholder="Contoh: Sony A7S III Body" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-white text-xs focus:outline-none focus:border-amber-400">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1.5">Brand / Merek <span class="text-rose-400">*</span></label>
                        <input type="text" name="brand" required placeholder="Contoh: Sony, Canon, Fujifilm, DJI" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-white text-xs focus:outline-none focus:border-amber-400">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1.5">Kategori Alat <span class="text-rose-400">*</span></label>
                        <select name="category_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-white text-xs focus:outline-none focus:border-amber-400">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1.5">Tarif Sewa Harian (Rupiah) <span class="text-rose-400">*</span></label>
                        <input type="number" name="daily_price" required placeholder="350000" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-white text-xs focus:outline-none focus:border-amber-400">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1.5">Jumlah Stok Unit <span class="text-rose-400">*</span></label>
                        <input type="number" name="stock" value="1" min="1" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-white text-xs focus:outline-none focus:border-amber-400">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1.5">Status Ketersediaan</label>
                        <select name="status" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-white text-xs focus:outline-none focus:border-amber-400">
                            <option value="available">Tersedia (Ready Sewa)</option>
                            <option value="rented">Sedang Disewa</option>
                            <option value="maintenance">Perawatan / Service</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-300 mb-1.5">URL Foto Kamera (Image URL)</label>
                    <input type="url" name="image" placeholder="https://images.unsplash.com/..." class="w-full px-3.5 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-white text-xs focus:outline-none focus:border-amber-400">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1.5">Spesifikasi Sensor</label>
                        <input type="text" name="sensor" placeholder="Contoh: 33MP Full-Frame Exmor R" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-white text-xs focus:outline-none focus:border-amber-400">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1.5">Resolusi Video / Fitur</label>
                        <input type="text" name="video_resolution" placeholder="Contoh: 4K 60p 10-Bit S-Cinetone" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-white text-xs focus:outline-none focus:border-amber-400">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-300 mb-1.5">Deskripsi Singkat</label>
                    <textarea name="description" rows="3" placeholder="Jelaskan kelebihan dan peruntukan unit kamera ini..." class="w-full px-3.5 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-white text-xs focus:outline-none focus:border-amber-400"></textarea>
                </div>

                <div class="pt-4 border-t border-slate-800 flex justify-end gap-3">
                    <button type="button" @click="showAddModal = false" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold">
                        Simpan ke Katalog
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
