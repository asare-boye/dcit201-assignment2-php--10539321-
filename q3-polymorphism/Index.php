<?php
declare(strict_types=1);

//Name: Nana Akua Agyeibea Asare-Boye | ID Number: 10539321 | Question 3: Polymorphism

require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf("Payment Method: %-32s \nAmount: GHS %.2f \nFee: GHS %.2f \nTotal: GHS %.2f", $method->getName(), $amount, $fee, $total);
}

//Polymorphism Test
echo "Polymorphism Tests";

$methods = [
    new MobileMoney(Network::Telecel, "0204055123"),
    new CardPayment("1010-4873-9292-1768"),
    new CashPayment(),
    new BankTransfer("FNB"),
];

$amount = 4500.00;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);

}

echo sprintf("\nTotal of all transactional fees is GHS %.2f\n\n", $totalFees);

//Invalid mobile money number tests

try{
    $invalidMomoNumber = new MobileMoney(Network::MTN, "+233209063857");
}catch(InvalidArgumentException $e){
    echo "Invalid Mobile Money Number: " . $e->getMessage() . "\n";
}
