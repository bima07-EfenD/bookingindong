<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Illuminate\Console\Command;

class FixBookingPrices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'booking:fix-prices';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Memperbaiki semua harga booking yang salah atau negatif';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔄 Memulai perbaikan harga booking...');

        $bookings = Booking::with('facility')->get();
        $updated = 0;
        $fixed = [];

        foreach ($bookings as $booking) {
            if ($booking->facility) {
                // Hitung ulang jumlah hari
                $tanggalMulai = \Carbon\Carbon::parse($booking->tanggal_mulai);
                $tanggalSelesai = \Carbon\Carbon::parse($booking->tanggal_selesai);
                $jumlahHari = $tanggalSelesai->diffInDays($tanggalMulai) + 1;
                $jumlahHari = max(1, intval($jumlahHari));

                // Hitung total harga yang benar
                $totalHargaBaru = max(0, $booking->facility->harga_per_hari * $jumlahHari);

                // Update jika berbeda atau jika negatif
                if ($booking->total_harga != $totalHargaBaru || $booking->total_harga < 0) {
                    $booking->update([
                        'harga_per_hari' => $booking->facility->harga_per_hari,
                        'total_harga' => $totalHargaBaru
                    ]);
                    $updated++;

                    $fixed[] = [
                        'ID' => $booking->id,
                        'Lama' => 'Rp ' . number_format($booking->total_harga, 0, ',', '.'),
                        'Baru' => 'Rp ' . number_format($totalHargaBaru, 0, ',', '.'),
                        'Hari' => $jumlahHari
                    ];
                }
            }
        }

        if ($updated > 0) {
            $this->table(['ID', 'Harga Lama', 'Harga Baru', 'Jumlah Hari'], $fixed);
            $this->info("✅ Total harga diperbaiki untuk $updated pemesanan!");
        } else {
            $this->info("✅ Semua harga sudah benar, tidak ada yang perlu diperbaiki.");
        }

        return 0;
    }
}
