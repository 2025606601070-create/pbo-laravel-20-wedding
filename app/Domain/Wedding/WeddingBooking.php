<?php
namespace App\Domain\Wedding;

class WeddingBooking
{
    protected string $eventDate;
    protected float $totalPrice;

    public function __construct(string $eventDate, float $totalPrice)
    {
        $this->eventDate = $eventDate;
        $this->totalPrice = $totalPrice;
    }

    public function getEventDate(): string { return $this->eventDate; }
    public function getTotalPrice(): float { return $this->totalPrice; }

    public function getMinimumDeposit(float $percentage = 0.30): float
    {
        return $this->totalPrice * $percentage;
    }

    public function getRemainingBalance(float $deposit): float
    {
        return max(0, $this->totalPrice - $deposit);
    }
}
