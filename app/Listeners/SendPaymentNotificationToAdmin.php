<?php

namespace App\Listeners;

use App\Events\PaymentSettled;
use Illuminate\Support\Facades\Mail;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendPaymentNotificationToAdmin implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(PaymentSettled $event): void
    {
        $booking = $event->booking;

        // Log payment settlement
        \Log::info("PaymentSettled Event triggered for Booking #{$booking->id}");

        // Ambil semua admin users
        $admins = \App\Models\User::where('role_id', 2)->get(); // role_id 2 adalah admin

        // Kirim email ke semua admin
        foreach ($admins as $admin) {
            try {
                Mail::send('emails.payment-settled-admin', [
                    'booking' => $booking,
                    'admin' => $admin,
                ], function ($message) use ($admin) {
                    $message->to($admin->email)
                            ->subject('Pembayaran Booking Berhasil - #' . $booking->id);
                });

                \Log::info("Email sent to admin: {$admin->email}");
            } catch (\Exception $e) {
                \Log::error("Failed to send email to admin {$admin->email}: " . $e->getMessage());
            }
        }

        // Kirim email ke customer juga
        try {
            Mail::send('emails.payment-settled-customer', [
                'booking' => $booking,
                'customer' => $booking->user,
            ], function ($message) use ($booking) {
                $message->to($booking->user->email)
                        ->subject('Pembayaran Berhasil - Booking #' . $booking->id);
            });

            \Log::info("Payment confirmation email sent to customer: {$booking->user->email}");
        } catch (\Exception $e) {
            \Log::error("Failed to send email to customer: " . $e->getMessage());
        }
    }
}
