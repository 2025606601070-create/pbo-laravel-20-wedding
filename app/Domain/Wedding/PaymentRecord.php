<?php
namespace App\Domain\Wedding;

class PaymentRecord
{
    private float $amount;
    private string $method;

    public function __construct(float $amount, string $method)
    {
        $this->amount = $amount;
        $this->method = $method;
    }

    public function getAmount(): float { return $this->amount; }
    public function getMethod(): string { return $this->method; }
}
