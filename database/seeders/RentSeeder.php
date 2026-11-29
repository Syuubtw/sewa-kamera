<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Rent;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class RentSeeder extends Seeder
{
    public function run(): void
    {
        $a7iv = Product::where('slug', 'sony-alpha-a7-iv')->first();
        $r6m2 = Product::where('slug', 'canon-eos-r6-mark-ii')->first();
        $xt5 = Product::where('slug', 'fujifilm-x-t5-silver')->first();
        $mini4 = Product::where('slug', 'dji-mini-4-pro-fly-more-plus')->first();

        if (!$a7iv) return;

        $samples = [
            [
                'rental_code' => 'LR-20261125-A101',
                'product_id' => $a7iv->id,
                'customer_name' => 'Dimas Arya Pratama',
                'customer_phone' => '081234567890',
                'customer_email' => 'dimas.arya@gmail.com',
                'customer_nik' => '3273012903960001',
                'customer_address' => 'Jl. Dago Asri No. 14, Coblong, Bandung',
                'guarantee_type' => 'KTP Asli',
                'start_date' => Carbon::today()->subDays(4),
                'end_date' => Carbon::today()->subDays(1),
                'duration_days' => 3,
                'price_per_day' => $a7iv->daily_price,
                'total_price' => $a7iv->daily_price * 3,
                'payment_method' => 'Transfer Bank / QRIS',
                'payment_status' => 'paid',
                'status' => 'completed',
                'notes' => 'Penyewaan untuk job dokumentasi wisuda ITB.',
            ],
            [
                'rental_code' => 'LR-20261128-B202',
                'product_id' => $r6m2 ? $r6m2->id : $a7iv->id,
                'customer_name' => 'Sarah Nurhaliza',
                'customer_phone' => '087788991122',
                'customer_email' => 'sarah.lens@yahoo.com',
                'customer_nik' => '3171055508980003',
                'customer_address' => 'Jl. Kemang Raya No. 22B, Mampang, Jakarta Selatan',
                'guarantee_type' => 'SIM A/C',
                'start_date' => Carbon::today()->subDays(1),
                'end_date' => Carbon::today()->addDays(2),
                'duration_days' => 3,
                'price_per_day' => $r6m2 ? $r6m2->daily_price : $a7iv->daily_price,
                'total_price' => ($r6m2 ? $r6m2->daily_price : $a7iv->daily_price) * 3,
                'payment_method' => 'Transfer Bank / QRIS',
                'payment_status' => 'paid',
                'status' => 'active',
                'notes' => 'Sewa untuk acara prewedding outdoor di Lembang.',
            ],
            [
                'rental_code' => 'LR-20261129-C303',
                'product_id' => $mini4 ? $mini4->id : $a7iv->id,
                'customer_name' => 'Budi Santoso',
                'customer_phone' => '081398765432',
                'customer_email' => 'budi.santoso@gmail.com',
                'customer_nik' => '3374021204950002',
                'customer_address' => 'Jl. R.E. Martadinata No. 58, Riau, Bandung',
                'guarantee_type' => 'KTP Asli',
                'start_date' => Carbon::today()->addDays(1),
                'end_date' => Carbon::today()->addDays(3),
                'duration_days' => 2,
                'price_per_day' => $mini4 ? $mini4->daily_price : $a7iv->daily_price,
                'total_price' => ($mini4 ? $mini4->daily_price : $a7iv->daily_price) * 2,
                'payment_method' => 'Transfer Bank / QRIS',
                'payment_status' => 'pending',
                'status' => 'pending',
                'notes' => 'Kamera drone untuk shooting aerial pemandangan Pangalengan.',
            ],
        ];

        foreach ($samples as $s) {
            Rent::updateOrCreate(['rental_code' => $s['rental_code']], $s);
        }
    }
}
