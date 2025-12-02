<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Midtrans\Snap;
use Midtrans\Config;
use App\Models\Booking;
use App\Events\PaymentSettled;

class PaymentController extends Controller
{
    public function index()
    {
        return view('pelanggan.payment');
    }

    public function __construct()
    {
        // Konfigurasi Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$clientKey = config('midtrans.client_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    /**
     * Proses pembayaran Midtrans
     */
    public function pay(Request $request)
    {
        // Validasi data booking dari request
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
        ]);

        // Ambil data booking berdasarkan ID
        $booking = Booking::find($request->booking_id);

        // ✅ VALIDASI: Cegah pembayaran jika booking sudah dibayar
        if ($booking->isPaid()) {
            Log::warning("Attempted duplicate payment for booking {$booking->id} - already paid");
            return response()->json([
                'status' => 'error',
                'message' => 'Booking ini sudah dibayar. Tidak bisa membayar dua kali!'
            ], 400);
        }

        // ✅ VALIDASI: Cegah pembayaran jika booking tidak bisa dibayar
        if (!$booking->canBePaid()) {
            Log::warning("Attempted payment for non-payable booking {$booking->id} - Status: {$booking->status}, Payment Status: {$booking->payment_status}");

            // Tentukan alasan mengapa tidak bisa dibayar
            if ($booking->payment_status === 'settlement') {
                $reason = "Booking sudah dibayar (Settlement).";
            } elseif ($booking->isPaid()) {
                $reason = "Booking sudah dibayar dan di-approve.";
            } elseif (!in_array($booking->status, ['pending', 'approved'])) {
                $reason = "Status booking tidak valid (harus Pending atau Approved). Status: " . ucfirst($booking->status);
            } elseif ($booking->paid_at !== null) {
                $reason = "Booking sudah pernah dibayar sebelumnya.";
            } else {
                $reason = "Alasan tidak diketahui.";
            }

            return response()->json([
                'status' => 'error',
                'message' => 'Booking tidak bisa dibayar. ' . $reason
            ], 400);
        }

        // ✅ VALIDASI: Owner check - pastikan user membayar booking mereka sendiri
        if ($booking->user_id !== Auth::id()) {
            Log::warning("Unauthorized payment attempt for booking {$booking->id} by user " . Auth::id());
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak berhak membayar booking ini!'
            ], 403);
        }

        // Konfigurasi Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$clientKey = config('midtrans.client_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        try {
            // Hitung ulang jumlah hari dan total harga dengan formula yang benar
            $tanggalMulai = \Carbon\Carbon::parse($booking->tanggal_mulai);
            $tanggalSelesai = \Carbon\Carbon::parse($booking->tanggal_selesai);

            // Gunakan abs() untuk memastikan nilai positif
            $jumlahHari = abs($tanggalSelesai->diffInDays($tanggalMulai)) + 1;
            $totalHargaBener = (int) ($booking->harga_per_hari * $jumlahHari);

            Log::info('Payment Calculation', [
                'booking_id' => $booking->id,
                'user_id' => Auth::id(),
                'tanggal_mulai' => $booking->tanggal_mulai,
                'tanggal_selesai' => $booking->tanggal_selesai,
                'jumlah_hari' => $jumlahHari,
                'harga_per_hari' => $booking->harga_per_hari,
                'total_harga_benar' => $totalHargaBener,
                'total_harga_database' => $booking->total_harga,
            ]);

            // Validasi total harga harus >= 0.01 untuk Midtrans
            if ($totalHargaBener < 1) {
                throw new \Exception('Total harga tidak valid. Minimal harus Rp 1. Jumlah hari: ' . $jumlahHari);
            }

            // Generate order_id yang unik dengan timestamp
            $orderId = 'ORDER-' . $booking->id . '-' . time();

            // Konfigurasi parameter pembayaran dengan total harga yang benar
            $params = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => $totalHargaBener,
                ],
                'customer_details' => [
                    'first_name' => $booking->user->name,
                    'email' => $booking->user->email,
                    'phone' => $booking->user->phone ?? '08123456789',
                ],
                'item_details' => [
                    [
                        'id' => 'FACILITY-' . $booking->facility_id,
                        'price' => $totalHargaBener,
                        'quantity' => 1,
                        'name' => ($booking->facility->nama ?? 'Fasilitas') . ' (' . $jumlahHari . ' hari)',
                    ],
                ],
            ];

            Log::info('Midtrans Payment Request: ', $params);

            // Buat Snap Token dari Midtrans
            $snapToken = Snap::getSnapToken($params);

            Log::info('Snap Token Created: ' . substr($snapToken, 0, 30) . '...');

            // Simpan order_id ke booking dan set payment_status menjadi pending
            $booking->update([
                'order_id' => $orderId,
                'payment_status' => 'pending'
            ]);

            return view('pelanggan.payment', [
                'snapToken' => $snapToken,
                'booking' => $booking,
                'clientKey' => config('midtrans.client_key'),
            ]);
        } catch (\Exception $e) {
            Log::error('Midtrans Error: ' . $e->getMessage());

            // Fallback: Jika Midtrans error, tampilkan halaman pembayaran manual
            return view('pelanggan.payment', [
                'snapToken' => null,
                'booking' => $booking,
                'clientKey' => config('midtrans.client_key'),
                'error' => 'Error: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Callback Midtrans untuk update status pembayaran
     * ✅ Dengan idempotency check untuk mencegah duplicate processing
     */
    public function callback(Request $request)
    {
        // Ambil data dari callback Midtrans
        $data = $request->all();

        // Log data callback untuk debugging
        Log::info('Midtrans Callback: ', $data);

        // Update status pembayaran di tabel booking
        if (isset($data['transaction_status']) && isset($data['order_id'])) {
            // Cari booking berdasarkan order_id
            $booking = Booking::where('order_id', $data['order_id'])->first();

            if ($booking) {
                // ✅ IDEMPOTENCY CHECK: Jangan proses jika sudah pernah settlement
                if ($data['transaction_status'] == 'settlement') {

                    // Cek apakah booking sudah pernah di-mark sebagai settlement
                    if ($booking->payment_status === 'settlement') {
                        Log::info("Duplicate settlement callback for booking {$booking->id} - ignoring");
                        return response()->json(['message' => 'Already processed']);
                    }

                    // Pembayaran berhasil - ubah status menjadi approved
                    $booking->update([
                        'status' => 'approved',
                        'payment_status' => 'settlement',
                        'paid_at' => now() // Catat waktu pembayaran berhasil
                    ]);
                    Log::info("✅ Booking {$booking->id} berhasil dibayar - status: approved, payment_status: settlement");

                    // Trigger event untuk notifikasi admin
                    PaymentSettled::dispatch($booking);

                } elseif (in_array($data['transaction_status'], ['cancel', 'deny'])) {

                    // ✅ IDEMPOTENCY: Cek apakah sudah pernah di-mark sebagai failed
                    if ($booking->payment_status === 'failed') {
                        Log::info("Duplicate failed callback for booking {$booking->id} - ignoring");
                        return response()->json(['message' => 'Already processed']);
                    }

                    // Pembayaran gagal/dibatalkan
                    $booking->update([
                        'status' => 'pending',
                        'payment_status' => 'failed'
                    ]);
                    Log::info("❌ Pembayaran untuk booking {$booking->id} gagal - status: pending, payment_status: failed");

                } elseif ($data['transaction_status'] == 'expire') {

                    // ✅ IDEMPOTENCY: Cek apakah sudah pernah di-mark sebagai expired
                    if ($booking->payment_status === 'expired') {
                        Log::info("Duplicate expired callback for booking {$booking->id} - ignoring");
                        return response()->json(['message' => 'Already processed']);
                    }

                    // Pembayaran expired
                    $booking->update([
                        'status' => 'pending',
                        'payment_status' => 'expired'
                    ]);
                    Log::info("⏰ Pembayaran untuk booking {$booking->id} expired - status: pending, payment_status: expired");

                } else {
                    // Pembayaran pending
                    $booking->update(['payment_status' => 'pending']);
                }
            } else {
                Log::error("Booking not found for order_id: {$data['order_id']}");
            }
        }

        return response()->json(['message' => 'Callback processed successfully']);
    }

    public function handleNotification(Request $request)
    {
        // Ambil data dari Midtrans
        $notif = $request->all();
        $orderId = $notif['order_id'];
        $transactionStatus = $notif['transaction_status'];
        $fraudStatus = $notif['fraud_status'] ?? 'accept';

        // Cari booking berdasarkan order_id
        $booking = Booking::where('order_id', $orderId)->first();

        if (!$booking) {
            Log::error("Booking not found for order_id: {$orderId}");
            return response()->json(['message' => 'Order not found'], 404);
        }

        // ✅ IDEMPOTENCY CHECK: Jangan proses jika sudah pernah settlement
        if ($transactionStatus == 'settlement' && $fraudStatus == 'accept') {

            // Cek apakah sudah pernah settlement
            if ($booking->payment_status === 'settlement') {
                Log::info("Duplicate settlement notification for booking {$booking->id} - ignoring");
                return response()->json(['message' => 'Already processed'], 200);
            }

            // Pembayaran settlement - ubah status ke approved
            $booking->update([
                'status' => 'approved',
                'payment_status' => 'settlement',
                'paid_at' => now() // Catat waktu pembayaran berhasil
            ]);
            Log::info("✅ Booking {$booking->id} settlement accepted - status: approved, payment_status: settlement");

            // Trigger event untuk notifikasi admin
            PaymentSettled::dispatch($booking);

        } elseif ($transactionStatus == 'pending') {
            // Pembayaran masih pending
            $booking->update(['payment_status' => 'pending']);
            Log::info("⏳ Booking {$booking->id} - payment still pending");

        } elseif ($transactionStatus == 'expire') {

            // ✅ IDEMPOTENCY: Cek apakah sudah pernah expired
            if ($booking->payment_status === 'expired') {
                Log::info("Duplicate expired notification for booking {$booking->id} - ignoring");
                return response()->json(['message' => 'Already processed'], 200);
            }

            // Pembayaran expired
            $booking->update([
                'status' => 'pending',
                'payment_status' => 'expired'
            ]);
            Log::info("⏰ Pembayaran untuk booking {$booking->id} expired - status: pending");

        } elseif ($transactionStatus == 'cancel' || $transactionStatus == 'deny') {

            // ✅ IDEMPOTENCY: Cek apakah sudah pernah failed
            if ($booking->payment_status === 'failed') {
                Log::info("Duplicate failed notification for booking {$booking->id} - ignoring");
                return response()->json(['message' => 'Already processed'], 200);
            }

            // Pembayaran dibatalkan atau ditolak
            $booking->update([
                'status' => 'pending',
                'payment_status' => 'failed'
            ]);
            Log::info("❌ Pembayaran untuk booking {$booking->id} cancelled/denied - status: pending");
        }

        return response()->json(['message' => 'Notification handled'], 200);
    }

    /**
     * Test Midtrans Configuration
     */
    public function testMidtrans()
    {
        try {
            $serverKey = config('midtrans.server_key');
            $clientKey = config('midtrans.client_key');
            $isProduction = config('midtrans.is_production');

            Log::info('=== MIDTRANS CONFIG TEST ===');
            Log::info('Server Key: ' . substr($serverKey, 0, 10) . '...');
            Log::info('Client Key: ' . substr($clientKey, 0, 10) . '...');
            Log::info('Is Production: ' . ($isProduction ? 'YES' : 'NO'));

            // Set konfigurasi Midtrans
            Config::$serverKey = $serverKey;
            Config::$clientKey = $clientKey;
            Config::$isProduction = $isProduction;
            Config::$isSanitized = true;
            Config::$is3ds = true;

            // Test dengan simple transaction
            $testParams = [
                'transaction_details' => [
                    'order_id' => 'TEST-' . time(),
                    'gross_amount' => 10000,
                ],
                'customer_details' => [
                    'first_name' => 'Test',
                    'email' => 'test@example.com',
                ],
            ];

            Log::info('Testing Snap Token creation...');
            $snapToken = Snap::getSnapToken($testParams);
            Log::info('SUCCESS! Snap Token: ' . substr($snapToken, 0, 20) . '...');

            return response()->json([
                'status' => 'success',
                'message' => 'Midtrans configuration is working!',
                'snap_token' => $snapToken
            ]);

        } catch (\Exception $e) {
            Log::error('MIDTRANS TEST FAILED: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'server_key' => substr(config('midtrans.server_key'), 0, 20) . '...',
                'client_key' => substr(config('midtrans.client_key'), 0, 20) . '...',
            ], 500);
        }
    }

}
