<?php
declare(strict_types=1);

//Name: Nana Akua Agyeibea Asare-Boye | ID Number: 10539321 | Question 4: Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}