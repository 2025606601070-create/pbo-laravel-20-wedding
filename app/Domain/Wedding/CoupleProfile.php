<?php
namespace App\Domain\Wedding;

class CoupleProfile
{
    private string $brideName;
    private string $groomName;

    public function __construct(string $brideName, string $groomName)
    {
        $this->brideName = $brideName;
        $this->groomName = $groomName;
    }

    public function getDisplayName(): string
    {
        return $this->brideName . ' & ' . $this->groomName;
    }

    public function setBrideName(string $name): void { $this->brideName = $name; }
    public function getBrideName(): string { return $this->brideName; }

    public function __destruct()
    {
        // Lifecycle hook: tidak melakukan operasi eksternal saat objek dihancurkan.
    }
}
