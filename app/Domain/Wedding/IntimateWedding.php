<?php
namespace App\Domain\Wedding;

class IntimateWedding extends WeddingPackage
{
    public function calculateBasePrice(): float
    {
        return $this->basePrice + 1500000;
    }
}
