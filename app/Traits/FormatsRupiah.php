<?php
namespace App\Traits;

trait FormatsRupiah
{
    public function rupiah(float|int $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}
