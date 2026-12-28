<?php
declare(strict_types=1);

//Name: Nana Akua Agyeibea Asare-Boye | ID Number: 10539321 | Question 2: Inheritance


require_once __DIR__ . 'Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $SKU,
        private string $expiryDate
    ){
        parent::__construct($name, $price, $SKU);
    }

    public function isExpired(string $today): bool
    {
        return $today > $this->expirationDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . "\nThis food item expires on {$this->expiryDate}";
    }
}