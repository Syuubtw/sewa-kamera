@extends('layouts.app')

@section('title', 'Manajemen Transaksi Sewa - LensRent Admin')

@section('content')
<div class="py-10 bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8 pb-6 border-b border-slate-800">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="text-xs text-amber-400 font-semibold flex items-center gap-1 mb-1">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Dashboard
                </a>
                <h1 class="text-3xl font-extrabold text-white">Daftar Transaksi Penyewaan</h1>
                <p class="text-xs text-slate-400 mt-1">Kelola status pesanan, pembayaran, dan serah terima unit kamera.</p>
            </div>
            <a href="{{ route('rental.create') }}" class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-bold flex items-center gap-2 transition-colors">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Sewa Manual</span>
            </a>
        </div>

        <!-- Filter Bar -->
        <div class="rounded-3xl bg-slate-900 border border-slate-800 p-6 mb-8">
            <form action="{{ route('admin.rentals.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4 justify-between items-center">
                <!-- Status Pills -->
                <div class="flex flex-wrap gap-2 w-full sm:w-auto">
                    <a href="{{ route('admin.rentals.index') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold {{ !request('status') || request('status') === 'all' ? 'bg-amber-500 text-slate-950' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">
                        Semua
                    </a>
                    <a href="{{ route('admin.rentals.index', ['status' => 'pending']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold {{ request('status') === 'pending' ? 'bg-amber-500 text-slate-950' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">
                        Pending
                    </a>
                    <a href="{{ route('admin.rentals.index', ['status' => 'confirmed']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold {{ request('status') === 'confirmed' ? 'bg-amber-500 text-slate-950' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">
                        Konfirmasi
                    </a>
                    <a href="{{ route('admin.rentals.index', ['status' => 'active']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold {{ request('status') === 'active' ? 'bg-amber-500 text-slate-950' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">
                        Sedang Disewa
                    </a>
                    <a href="{{ route('admin.rentals.index', ['status' => 'completed']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold {{ request('status') === 'completed' ? 'bg-amber-500 text-slate-950' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">
                        Selesai
                    </a>
                </div>

                <!-- Search -->
                <div class="relative w-full sm:w-72">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode sewa, nama penyewa..." class="w-full pl-9 pr-3 py-2 rounded-xl bg-slate-800 border border-slate-700 text-white text-xs focus:outline-none focus:border-amber-400">
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="rounded-3xl bg-slate-900 border border-slate-800 overflow-hidden shadow-2xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-950/60 text-slate-400 border-b border-slate-800 uppercase tracking-wider text-[11px]">
                        <tr>
                            <th class="px-6 py-4">Kode Ref</th>
                            <th class="px-6 py-4">Penyewa</th>
                            <th class="px-6 py-4">Kamera / Unit</th>
                            <th class="px-6 py-4">Jadwal Sewa</th>
                            <th class="px-6 py-4">Total Biaya</th>
                            <th class="px-6 py-4">Status & Pembayaran</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($rentals as $rent)
                            <tr class="hover:bg-slate-800/40 transition-colors">
                                <td class="px-6 py-4">
                                    <a href="{{ route('rental.show', $rent->rental_code) }}" class="font-mono font-bold text-amber-400 hover:underline">
                                        {{ $rent->rental_code }}
                                    </a>
                                    <span class="text-[10px] text-slate-500 block">{{ $rent->created_at->format('d/m/Y') }}</span>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="font-bold text-white">{{ $rent->customer_name }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $rent->customer_phone }}</div>
                                    <span class="text-[10px] text-slate-500">Jaminan: {{ $rent->guarantee_type }}</span>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="font-medium text-white">{{ $rent->product->name }}</div>
                                    <span class="text-[11px] text-slate-400">{{ $rent->product->brand }}</span>
                                </td>

                                <td class="px-6 py-4">
                                    <div>{{ $rent->start_date->format('d M') }} - {{ $rent->end_date->format('d M Y') }}</div>
                                    <span class="text-[11px] text-slate-400 font-medium">{{ $rent->duration_days }} Hari</span>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="font-bold text-white">{{ $rent->formatted_total }}</div>
                                    <span class="text-[10px] text-slate-500">{{ $rent->payment_method }}</span>
                                </td>

                                <td class="px-6 py-4">
                                    <form action="{{ route('admin.rentals.updateStatus', $rent->id) }}" method="POST" class="space-y-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="text-xs px-2 py-1 rounded bg-slate-800 border border-slate-700 text-white focus:outline-none w-full">
                                            <option value="pending" {{ $rent->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="confirmed" {{ $rent->status === 'confirmed' ? 'selected' : '' }}>Konfirmasi</option>
                                            <option value="active" {{ $rent->status === 'active' ? 'selected' : '' }}>Sedang Disewa</option>
                                            <option value="completed" {{ $rent->status === 'completed' ? 'selected' : '' }}>Selesai</option>
                                            <option value="cancelled" {{ $rent->status === 'cancelled' ? 'selected' : '' }}>Batal</option>
                                        </select>
                                        <select name="payment_status" onchange="this.form.submit()" class="text-[11px] px-2 py-0.5 rounded bg-slate-800 border border-slate-700 text-slate-300 focus:outline-none w-full">
                                            <option value="pending" {{ $rent->payment_status === 'pending' ? 'selected' : '' }}>Belum Lunas</option>
                                            <option value="paid" {{ $rent->payment_status === 'paid' ? 'selected' : '' }}>Lunas</option>
                                            <option value="refunded" {{ $rent->payment_status === 'refunded' ? 'selected' : '' }}>Refund</option>
                                        </select>
                                    </form>
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('rental.show', $rent->rental_code) }}" class="p-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300" title="Buka Invoice">
                                            <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                                        </a>
                                        <form action="{{ route('admin.rentals.destroy', $rent->id) }}" method="POST" onsubmit="return confirm('Hapus permanen data rental ini?')">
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
                                <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                    Tidak ada data penyewaan kamera yang sesuai filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-6 border-t border-slate-800">
                {{ $rentals->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
