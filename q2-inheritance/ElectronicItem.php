<?php 
declare(stricy_types=1);

//Name: Nana Akua Agyeibea Asare-Boye | ID Number: 10539321 | Question 2: Inheritance


require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $SKU,
        protected int $warrantyMonths
    ){
        parent::__construct($name, $price, $SKU);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . "\n There is {$this->warrantyMonths} months of warranty left on this item.";
    }

}