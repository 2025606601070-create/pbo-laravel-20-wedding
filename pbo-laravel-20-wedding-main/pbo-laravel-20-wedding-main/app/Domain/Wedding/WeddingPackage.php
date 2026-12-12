<?php
namespace App\Domain\Wedding;

abstract class WeddingPackage
{
    protected string $name;
    protected float $basePrice;

    public function __construct(string $name, float $basePrice)
    {
        $this->name = $name;
        $this->basePrice = $basePrice;
    }

    abstract public function calculateBasePrice(): float;

    final public function getName(): string { return $this->name; }
    public function getBasePrice(): float { return $this->basePrice; }
}
