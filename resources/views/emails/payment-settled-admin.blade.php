<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #4CAF50; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { background-color: #f9f9f9; padding: 20px; border: 1px solid #ddd; border-radius: 0 0 5px 5px; }
        .detail-box { background-color: white; padding: 15px; margin: 15px 0; border-left: 4px solid #4CAF50; }
        .detail-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #eee; }
        .detail-row:last-child { border-bottom: none; }
        .label { font-weight: bold; color: #666; }
        .value { color: #333; }
        .amount { font-size: 18px; font-weight: bold; color: #4CAF50; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .status-badge { display: inline-block; padding: 8px 12px; background-color: #4CAF50; color: white; border-radius: 3px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>✅ Pembayaran Booking Berhasil</h2>
        </div>

        <div class="content">
            <p>Halo <strong>Admin</strong>,</p>

            <p>Pembayaran untuk booking fasilitas telah berhasil diproses. Berikut adalah detail lengkapnya:</p>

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
                    <span class="label">Order ID:</span>
                    <span class="value">{{ $booking->order_id ?? 'N/A' }}</span>
                </div>
            </div>

            <h3>📋 Detail Penyewa</h3>
            <div class="detail-box">
                <div class="detail-row">
                    <span class="label">Nama Penyewa:</span>
                    <span class="value">{{ $booking->user->name }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Email:</span>
                    <span class="value">{{ $booking->user->email }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Tipe Penyewa:</span>
                    <span class="value">{{ $booking->tipe_penyewa }}</span>
                </div>
            </div>

            <h3>🏢 Detail Fasilitas</h3>
            <div class="detail-box">
                <div class="detail-row">
                    <span class="label">Fasilitas:</span>
                    <span class="value">{{ $booking->facility->nama }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Kategori:</span>
                    <span class="value">{{ $booking->facility->category->nama ?? 'N/A' }}</span>
                </div>
            </div>

            <h3>📅 Periode Penggunaan</h3>
            <div class="detail-box">
                <div class="detail-row">
                    <span class="label">Tanggal Mulai:</span>
                    <span class="value">{{ $booking->tanggal_mulai->format('d M Y') }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Tanggal Selesai:</span>
                    <span class="value">{{ $booking->tanggal_selesai->format('d M Y') }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Durasi:</span>
                    <span class="value">{{ $booking->jumlah_hari }} hari</span>
                </div>
            </div>

            <h3>💰 Ringkasan Pembayaran</h3>
            <div class="detail-box">
                <div class="detail-row">
                    <span class="label">Harga per Hari:</span>
                    <span class="value">Rp {{ number_format($booking->harga_per_hari, 0, ',', '.') }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Total Pembayaran:</span>
                    <span class="amount">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</span>
                </div>
            </div>

            @if($booking->catatan)
            <h3>📝 Catatan Penyewa</h3>
            <div class="detail-box">
                <p>{{ $booking->catatan }}</p>
            </div>
            @endif

            <p style="margin-top: 20px; padding: 15px; background-color: #e8f5e9; border-radius: 3px;">
                <strong>⚠️ Catatan untuk Admin:</strong><br>
                Booking ini telah dibayar dan status otomatis berubah menjadi <strong>APPROVED</strong>.
                Anda dapat segera mempersiapkan fasilitas untuk penyewa.
            </p>

            <p style="margin-top: 20px;">
                Untuk detail lebih lanjut, silakan login ke dashboard admin.
            </p>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} Sistem Booking Fasilitas. Semua hak dilindungi.</p>
        </div>
    </div>
</body>
</html>
