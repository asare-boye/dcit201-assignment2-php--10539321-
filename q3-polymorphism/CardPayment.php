<?php
declare(strict_types=1);

//Name: Nana Akua Agyeibea Asare-Boye | ID Number: 10539321 | Question 3: Polymorphism

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $lastFourDigits;
    public function __construct(string $cardNumber)
    {
        $justDigits = str_replace([' ', '-'], '', $cardNumber);
        if(!ctype_digit($justDigits) || strlen($justDigits) < 4) {
            throw new InvalidArgumentException ("Card Number must contain at least four valid digits");
        }

        $this->lastFourDigits = substr($justDigits, -4);
    }

    public function getName(): string
    {
        return "Card Number ends with {$this->lastFourDigits}";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}