<?php
declare(strict_types=1);

class Person
{
    public function __construct(private string $name, private array $items) {}

    public function leaveHome(): string
    {
        $parts = [];
        foreach ($this->items as $item) {
            $parts[] = $item->describe();
        }

        return "{$this->name} leaves home and takes " . implode(", ", $parts) . ".";
    }
}