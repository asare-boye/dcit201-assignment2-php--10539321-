<?php
declare(strict_types=1);

//Name: Nana Akua Agyeibea Asare-Boye | ID Number: 10539321 | Question 2: Inheritance


require_once __DIR__ . '/ElectronicItem.php';
class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $SKU,
        int $warrantyMonths,
        private int $storageGb
    ){
        parent::__construct($name, $price, $SKU, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . "\nThere storage is {$this->storageGb}GB";
    }
}