<?php
declare(strict_types=1);

//Name: Nana Akua Agyeibea Asare-Boye | ID Number: 10539321 | Question 1: Inheritance

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $SKU // SKU is Stock Code
    ){}

    final public function getSKU(): string
    {
        return $this->SKU;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf("%s (%s) - GHS %.2f", $this->name, $this->SKU, $this->price);
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent > 0 && $percent <= 100){
            $this->price -= $this->price * ($percent/100);
        }
    }
}
