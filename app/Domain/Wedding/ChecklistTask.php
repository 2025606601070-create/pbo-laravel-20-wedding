<?php
namespace App\Domain\Wedding;

use App\Interfaces\ChecklistInterface;

class ChecklistTask implements ChecklistInterface
{
    private bool $completed = false;
    private string $title;

    public function __construct(string $title) { $this->title = $title; }

    public function markComplete(): bool
    {
        $this->completed = true;
        return $this->completed;
    }

    public function getStatusLabel(): string
    {
        return $this->completed ? 'Selesai' : 'Belum selesai';
    }
}
