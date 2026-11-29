@extends('layouts.app')

@section('title', 'Formulir Penyewaan Kamera Online - LensRent')

@section('content')
<div class="py-12 bg-slate-950">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Title -->
        <div class="mb-10 text-center">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Booking Cepat Online</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-white mt-1">Formulir Penyewaan Kamera</h1>
            <p class="text-sm text-slate-400 mt-2">
                Isi data peminjaman di bawah ini. Unit akan langsung kami siapkan untuk jadwal syuting Anda.
            </p>
        </div>

        <form action="{{ route('rental.store') }}" method="POST"
              x-data="{
                  productId: '{{ $selectedProduct ? $selectedProduct->id : ($products->first() ? $products->first()->id : '') }}',
                  startDate: '{{ request('start', date('Y-m-d')) }}',
                  endDate: '{{ date('Y-m-d', strtotime('+'.(request('days', 1) - 1).' days')) }}',
                  productsList: {{ $products->map(fn($p) => ['id' => $p->id, 'name' => $p->name, 'price' => $p->daily_price, 'image' => $p->image, 'brand' => $p->brand])->toJson() }},
                  
                  get selectedProduct() {
                      return this.productsList.find(p => p.id == this.productId) || this.productsList[0];
                  },
                  
                  get durationDays() {
                      if (!this.startDate || !this.endDate) return 1;
                      let start = new Date(this.startDate);
                      let end = new Date(this.endDate);
                      if (end < start) return 1;
                      let diffTime = Math.abs(end - start);
                      let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
                      return Math.max(1, diffDays);
                  },

                  get totalPrice() {
                      let price = this.selectedProduct ? this.selectedProduct.price : 0;
                      return this.durationDays * price;
                  },

                  formatRupiah(val) {
                      return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
                  }
              }"
              class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            @csrf

            <!-- Left Form Fields (8 cols) -->
            <div class="lg:col-span-8 space-y-8">
                <!-- Section 1: Pilihan Kamera & Durasi -->
                <div class="rounded-3xl bg-slate-900 border border-slate-800 p-6 sm:p-8 space-y-6">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-800">
                        <div class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center font-bold text-sm">1</div>
                        <div>
                            <h3 class="text-lg font-bold text-white">Pilih Kamera & Periode Sewa</h3>
                            <p class="text-xs text-slate-400">Pilih alat yang ingin Anda sewa dan tentukan tanggal pemakaian.</p>
                        </div>
                    </div>

                    <!-- Dropdown Kamera -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-2">Kamera / Gear yang Disewa <span class="text-rose-400">*</span></label>
                        <select name="product_id" x-model="productId" required class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-slate-700 text-white text-sm focus:outline-none focus:border-amber-400">
                            @foreach($products as $p)
                                <option value="{{ $p->id }}" {{ ($selectedProduct && $selectedProduct->id == $p->id) ? 'selected' : '' }}>
                                    {{ $p->brand }} {{ $p->name }} - {{ $p->formatted_price }}/hari
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tanggal Mulai & Tanggal Selesai -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-2">Tanggal Mulai Sewa <span class="text-rose-400">*</span></label>
                            <input type="date" name="start_date" x-model="startDate" min="{{ date('Y-m-d') }}" required class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-slate-700 text-white text-sm focus:outline-none focus:border-amber-400">
                            <span class="text-[11px] text-slate-500 mt-1 block">Waktu pengambilan mulai pukul 08:00 WIB</span>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-2">Tanggal Selesai (Pengembalian) <span class="text-rose-400">*</span></label>
                            <input type="date" name="end_date" x-model="endDate" :min="startDate" required class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-slate-700 text-white text-sm focus:outline-none focus:border-amber-400">
                            <span class="text-[11px] text-slate-500 mt-1 block">Batas pengembalian pukul 21:00 WIB</span>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Data Penyewa & Identitas -->
                <div class="rounded-3xl bg-slate-900 border border-slate-800 p-6 sm:p-8 space-y-6">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-800">
                        <div class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center font-bold text-sm">2</div>
                        <div>
                            <h3 class="text-lg font-bold text-white">Identitas Peminjam</h3>
                            <p class="text-xs text-slate-400">Data valid untuk keperluan administrasi dan serah terima unit.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-2">Nama Lengkap Sesuai KTP <span class="text-rose-400">*</span></label>
                            <input type="text" name="customer_name" value="{{ old('customer_name') }}" required placeholder="Contoh: Dimas Arya Pratama" class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-slate-700 text-white text-sm focus:outline-none focus:border-amber-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-2">Nomor WhatsApp Aktif <span class="text-rose-400">*</span></label>
                            <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" required placeholder="081234567890" class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-slate-700 text-white text-sm focus:outline-none focus:border-amber-400">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-2">Nomor Identitas (NIK KTP / No. SIM) <span class="text-rose-400">*</span></label>
                            <input type="text" name="customer_nik" value="{{ old('customer_nik') }}" required placeholder="16 digit NIK atau Nomor SIM" class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-slate-700 text-white text-sm focus:outline-none focus:border-amber-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-2">Dokumen Asli yang Dijaminkan <span class="text-rose-400">*</span></label>
                            <select name="guarantee_type" required class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-slate-700 text-white text-sm focus:outline-none focus:border-amber-400">
                                <option value="KTP Asli" {{ old('guarantee_type') == 'KTP Asli' ? 'selected' : '' }}>KTP Asli (Diserahkan saat serah terima)</option>
                                <option value="SIM A/C" {{ old('guarantee_type') == 'SIM A/C' ? 'selected' : '' }}>SIM A / C Asli</option>
                                <option value="Paspor" {{ old('guarantee_type') == 'Paspor' ? 'selected' : '' }}>Paspor Asli</option>
                                <option value="Kartu Mahasiswa" {{ old('guarantee_type') == 'Kartu Mahasiswa' ? 'selected' : '' }}>Kartu Mahasiswa Aktif + Fotokopi KK</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-2">Alamat Domisili Lengkap <span class="text-rose-400">*</span></label>
                        <textarea name="customer_address" rows="3" required placeholder="Tuliskan nama jalan, kelurahan, kecamatan, dan kota Anda saat ini" class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-slate-700 text-white text-sm focus:outline-none focus:border-amber-400">{{ old('customer_address') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-2">Catatan Tambahan / Kebutuhan Syuting (Opsional)</label>
                        <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Contoh: Tolong siapkan baterai cadangan ekstra atau kabel HDMI micro" class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-slate-700 text-white text-sm focus:outline-none focus:border-amber-400">
                    </div>
                </div>

                <!-- Section 3: Metode Pembayaran -->
                <div class="rounded-3xl bg-slate-900 border border-slate-800 p-6 sm:p-8 space-y-6">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-800">
                        <div class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center font-bold text-sm">3</div>
                        <div>
                            <h3 class="text-lg font-bold text-white">Metode Pembayaran</h3>
                            <p class="text-xs text-slate-400">Pilih metode pembayaran yang paling nyaman untuk Anda.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <label class="relative flex items-center gap-3 p-4 rounded-2xl bg-slate-800/80 border border-slate-700 hover:border-amber-500/50 cursor-pointer">
                            <input type="radio" name="payment_method" value="Transfer Bank / QRIS" checked class="text-amber-500 focus:ring-amber-400">
                            <div>
                                <span class="font-bold text-sm text-white block">Transfer Bank / QRIS</span>
                                <span class="text-xs text-slate-400 block mt-0.5">BCA, Mandiri, BNI, GoPay, OVO, ShopeePay</span>
                            </div>
                        </label>
                        <label class="relative flex items-center gap-3 p-4 rounded-2xl bg-slate-800/80 border border-slate-700 hover:border-amber-500/50 cursor-pointer">
                            <input type="radio" name="payment_method" value="Bayar di Toko / COD" class="text-amber-500 focus:ring-amber-400">
                            <div>
                                <span class="font-bold text-sm text-white block">Bayar di Tempat (Outlet/COD)</span>
                                <span class="text-xs text-slate-400 block mt-0.5">Bayar tunai atau EDC saat serah terima barang</span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Right Sticky Summary Card (4 cols) -->
            <div class="lg:col-span-4">
                <div class="sticky top-28 rounded-3xl bg-slate-900 border border-slate-800 p-6 sm:p-7 shadow-2xl space-y-6">
                    <h3 class="text-lg font-bold text-white flex items-center gap-2">
                        <i data-lucide="receipt" class="w-5 h-5 text-amber-400"></i>
                        Ringkasan Booking
                    </h3>

                    <!-- Selected Camera Preview -->
                    <div class="flex items-center gap-3 p-3 rounded-2xl bg-slate-800/60 border border-slate-700/50">
                        <img :src="selectedProduct?.image" alt="Camera preview" class="w-16 h-16 rounded-xl object-cover bg-slate-950 shrink-0">
                        <div class="overflow-hidden">
                            <span class="text-[10px] text-amber-400 uppercase font-bold block" x-text="selectedProduct?.brand"></span>
                            <h4 class="text-xs font-bold text-white truncate" x-text="selectedProduct?.name"></h4>
                            <span class="text-xs font-semibold text-slate-300 block mt-0.5" x-text="formatRupiah(selectedProduct?.price) + '/hari'"></span>
                        </div>
                    </div>

                    <!-- Calculation breakdown -->
                    <div class="space-y-3 text-xs text-slate-300 pt-2 border-t border-slate-800">
                        <div class="flex justify-between">
                            <span class="text-slate-400">Durasi Pemakaian:</span>
                            <span class="font-bold text-white"><span x-text="durationDays"></span> Hari</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Tanggal Mulai:</span>
                            <span class="font-medium text-white" x-text="startDate"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Tanggal Selesai:</span>
                            <span class="font-medium text-white" x-text="endDate"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Baterai Cadangan & Memory:</span>
                            <span class="text-emerald-400 font-semibold">FREE (Termasuk)</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Biaya Administrasi:</span>
                            <span class="text-emerald-400 font-semibold">Rp 0 (Gratis)</span>
                        </div>
                        <hr class="border-slate-800">
                        <div class="flex justify-between items-center text-sm font-bold text-white pt-1">
                            <span>Total Biaya Sewa:</span>
                            <span class="text-xl text-amber-400 font-extrabold" x-text="formatRupiah(totalPrice)"></span>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-amber-500 to-amber-400 hover:from-amber-400 hover:to-amber-300 text-slate-950 font-extrabold text-sm flex items-center justify-center gap-2 shadow-xl shadow-amber-500/20 transition-all">
                        <i data-lucide="check" class="w-4 h-4"></i>
                        <span>Konfirmasi Booking Sewa</span>
                    </button>

                    <p class="text-[11px] text-slate-500 text-center leading-relaxed">
                        Dengan menekan tombol di atas, Anda menyetujui syarat & ketentuan sewa alat kamera di LensRent.
                    </p>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
