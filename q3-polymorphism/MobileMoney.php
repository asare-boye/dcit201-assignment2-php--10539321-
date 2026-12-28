<?php
declare(strict_types=1);

//Name: Nana Akua Agyeibea Asare-Boye | ID Number: 10539321 | Question 3: Polymorphism

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private  Network $network,
        private string $phone
    ){
        if (strlen($phone) !== 10 || $phone[0] !== '0' || !ctype_digit($phone)){
            throw new InvalidArgumentException ("Your phone number must be 10 digits and start with a 0.");

        }
    }

    public function getName(): string
    {
        return "{$this->network->value} Mobile Money ({$this->phone})";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.01, 2);
    }
}