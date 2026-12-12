<?php
namespace App\Interfaces;

interface ChecklistInterface
{
    public function markComplete(): bool;
    public function getStatusLabel(): string;
}
