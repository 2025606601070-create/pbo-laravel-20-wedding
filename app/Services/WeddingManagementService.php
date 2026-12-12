<?php
namespace App\Services;

use App\Exceptions\InvalidWeddingBookingException;
use App\Models\Booking;
use App\Support\WeddingRules;
use Illuminate\Support\Facades\DB;

class WeddingManagementService
{
    public function createBooking(array $data): Booking
    {
        try {
            return DB::transaction(function () use ($data) {
                $package = \App\Models\WeddingPackage::findOrFail($data['wedding_package_id']);
                $deposit = (float) ($data['deposit'] ?? 0);
                $minimum = WeddingRules::minimumDeposit((float) $package->price);

                if ($deposit < $minimum) {
                    throw new InvalidWeddingBookingException(
                        'DP minimal 30% dari harga paket (Rp ' . number_format($minimum, 0, ',', '.') . ').'
                    );
                }

                return Booking::create($data);
            });
        } catch (InvalidWeddingBookingException $e) {
            throw $e;
        }
    }
}
