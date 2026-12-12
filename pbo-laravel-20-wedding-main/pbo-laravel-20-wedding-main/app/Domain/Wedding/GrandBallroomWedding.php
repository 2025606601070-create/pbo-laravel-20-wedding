<?php
namespace App\Domain\Wedding;

class GrandBallroomWedding extends WeddingPackage
{
    public function calculateBasePrice(): float
    {
        return $this->basePrice + 12000000;
    }
}
