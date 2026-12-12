<?php
namespace App\Domain\Wedding;

class VendorProfile
{
    private string $vendorName;
    private string $category;

    public function __construct(string $vendorName, string $category)
    {
        $this->vendorName = $vendorName;
        $this->category = $category;
    }

    public function getSummary(): string { return $this->vendorName . ' — ' . $this->category; }
}
