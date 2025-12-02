<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #2196F3; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { background-color: #f9f9f9; padding: 20px; border: 1px solid #ddd; border-radius: 0 0 5px 5px; }
        .detail-box { background-color: white; padding: 15px; margin: 15px 0; border-left: 4px solid #2196F3; }
        .detail-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #eee; }
        .detail-row:last-child { border-bottom: none; }
        .label { font-weight: bold; color: #666; }
        .value { color: #333; }
        .amount { font-size: 18px; font-weight: bold; color: #2196F3; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .status-badge { display: inline-block; padding: 8px 12px; background-color: #4CAF50; color: white; border-radius: 3px; font-weight: bold; }
        .success-box { background-color: #e8f5e9; border-left: 4px solid #4CAF50; padding: 15px; margin: 20px 0; border-radius: 3px; }
        .next-steps { background-color: #fff3e0; border-left: 4px solid #ff9800; padding: 15px; margin: 20px 0; border-radius: 3px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>✅ Pembayaran Berhasil Diterima!</h2>
        </div>

        <div class="content">
            <p>Halo <strong>{{ $customer->name }}</strong>,</p>

            <div class="success-box">
                <p><strong>🎉 Terima kasih telah melakukan pembayaran!</strong></p>
                <p>Booking Anda telah berhasil dibayar dan otomatis disetujui oleh sistem kami.</p>
            </div>

            <h3>📋 Detail Pembayaran</h3>
            <div class="detail-box">
                <div class="detail-row">
                    <span class="label">ID Booking:</span>
                    <span class="value">#{{ $booking->id }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Status Pembayaran:</span>
                    <span><span class="status-badge">{{ strtoupper($booking->payment_status) }}</span></span>
                </div>
                <div class="detail-row">
                    <span class="label">Status Booking:</span>
                    <span><span class="status-badge">{{ strtoupper($booking->status) }}</span></span>
                </div>
                <div class="detail-row">
                    <span class="label">Order ID:</span>
                    <span class="value">{{ $booking->order_id ?? 'N/A' }}</span>
                </div>
            </div>

            <h3>🏢 Detail Fasilitas yang Dipesan</h3>
            <div class="detail-box">
                <div class="detail-row">
                    <span class="label">Fasilitas:</span>
                    <span class="value"><strong>{{ $booking->facility->nama }}</strong></span>
                </div>
                <div class="detail-row">
                    <span class="label">Kategori:</span>
                    <span class="value">{{ $booking->facility->category->nama ?? 'N/A' }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Tipe Penyewa:</span>
                    <span class="value">{{ $booking->tipe_penyewa }}</span>
                </div>
            </div>

            <h3>📅 Jadwal Penggunaan</h3>
            <div class="detail-box">
                <div class="detail-row">
                    <span class="label">Tanggal Mulai:</span>
                    <span class="value"><strong>{{ $booking->tanggal_mulai->format('d M Y') }}</strong></span>
                </div>
                <div class="detail-row">
                    <span class="label">Tanggal Selesai:</span>
                    <span class="value"><strong>{{ $booking->tanggal_selesai->format('d M Y') }}</strong></span>
                </div>
                <div class="detail-row">
                    <span class="label">Durasi Penggunaan:</span>
                    <span class="value"><strong>{{ $booking->jumlah_hari }} hari</strong></span>
                </div>
            </div>

            <h3>💰 Ringkasan Pembayaran</h3>
            <div class="detail-box">
                <div class="detail-row">
                    <span class="label">Harga per Hari:</span>
                    <span class="value">Rp {{ number_format($booking->harga_per_hari, 0, ',', '.') }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Jumlah Hari:</span>
                    <span class="value">{{ $booking->jumlah_hari }} hari</span>
                </div>
                <div class="detail-row">
                    <span class="label">Total Pembayaran:</span>
                    <span class="amount">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="next-steps">
                <h3 style="margin-top: 0;">📌 Langkah Selanjutnya</h3>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>Booking Anda sudah disetujui dan siap digunakan</li>
                    <li>Tim admin akan mempersiapkan fasilitas untuk Anda</li>
                    <li>Anda akan menerima konfirmasi detail lebih lanjut sebelum tanggal penggunaan</li>
                    <li>Harap datang tepat waktu pada tanggal yang dijadwalkan</li>
                </ul>
            </div>

            @if($booking->catatan)
            <h3>📝 Catatan Anda</h3>
            <div class="detail-box">
                <p>{{ $booking->catatan }}</p>
            </div>
            @endif

            <p style="margin-top: 20px; padding: 15px; background-color: #f3e5f5; border-radius: 3px; border-left: 4px solid #9c27b0;">
                <strong>💡 Tips:</strong><br>
                Simpan email ini sebagai referensi. Anda dapat mengakses detail booking kapan saja melalui dashboard akun Anda dengan login ke sistem.
            </p>

            <p style="margin-top: 20px;">
                Jika ada pertanyaan atau butuh perubahan, silakan hubungi kami melalui halaman kontak atau email support.
            </p>

            <p style="margin-top: 20px;">
                Terima kasih telah mempercayai layanan kami! 🙏
            </p>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} Sistem Booking Fasilitas. Semua hak dilindungi.</p>
            <p>Email ini dikirim ke {{ $customer->email }}</p>
        </div>
    </div>
</body>
</html>
