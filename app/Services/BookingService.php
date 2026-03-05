<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Facades\DB;

class BookingService
{
    public function approveBooking($bookingId, $note = null)
    {
        return DB::transaction(function () use ($bookingId, $note) {
            $booking = Booking::findOrFail($bookingId);
            $user = auth()->user();

            // Jika yang approve adalah Level 1 (Manager)
            if ($user->approval_level == 1) {
                $booking->update([
                    'current_approval_level' => 2, // Naik ke level 2
                ]);
                LogService::log("Approved Level 1", "Booking #$bookingId approved by Manager");
            }
            // Jika yang approve adalah Level 2 (Head)
            elseif ($user->approval_level == 2) {
                $booking->update([
                    'status' => 'approved',
                ]);

                // Ubah status kendaraan menjadi sedang digunakan
                $booking->vehicle->update(['status' => 'in_use']);

                LogService::log("Approved Level 2", "Booking #$bookingId final approval by Head");
            }

            return $booking;
        });
    }

    public function rejectBooking($bookingId, $note = null)
    {
        $booking = Booking::findOrFail($bookingId);
        $booking->update(['status' => 'rejected']);

        LogService::log("Rejected Booking", "Booking #$bookingId rejected by " . auth()->user()->name);

        return $booking;
    }
}
