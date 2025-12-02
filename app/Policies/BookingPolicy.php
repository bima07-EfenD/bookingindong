<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    /**
     * Cek apakah user bisa melihat booking
     */
    public function view(User $user, Booking $booking)
    {
        return $user->id === $booking->user_id || $user->hasRole('admin');
    }

    /**
     * Cek apakah user bisa mengupdate booking
     */
    public function update(User $user, Booking $booking)
    {
        return $user->id === $booking->user_id && $booking->status === 'pending';
    }

    /**
     * Cek apakah user bisa menghapus/membatalkan booking
     */
    public function delete(User $user, Booking $booking)
    {
        return $user->id === $booking->user_id && $booking->status === 'pending';
    }
}
