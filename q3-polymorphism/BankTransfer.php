<?php
declare(strict_types=1);

//Name: Nana Akua Agyeibea Asare-Boye | ID Number: 10539321 | Question 3: Polymorphism

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName) {}

    public function getName(): string 
    {
        return "Bank Transfer to {$this->bankName}";

    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}