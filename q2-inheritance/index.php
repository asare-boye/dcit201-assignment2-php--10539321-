<?php
declare(strict_types=1);

//Name: Nana Akua Agyeibea Asare-Boye | ID Number: 10539321 | Question 2: Inheritance

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';


//Valid data inputs
echo "Campus Tuck Shop \n";

$today = "2026-12-26";

$chicken = new FoodItem("Frozen Chicken Wings", 55.00, "FF-043", "2027-02-02");
$shito = new FoodItem("Aisha Bottled Shito", 40.00, "CF-001", "2026-10-20" );
$watch = new ElectronicItem("Huawei Smartwatch",  350.00, "ED-002", 24);
$phone = new SmartPhone("Sony Xperia", 1200.00, "ESP-332", 18, 32);

//Expiration, Discount and Item Details
$products = [$chicken, $shito, $watch, $phone];

foreach ($products as $product){
   echo $product->getSummary() . "\n";
   if ($product instanceof FoodItem) {
       echo "Is this item expired on {$today}? " . ($product->isExpired($today) ? "Yes" : "No") . "\n";
   }

   echo "\n";

}

$phone->applyDiscount(33);
echo " Phone after 33% discount would cost " . $phone->getSummary() . "\n";

//Inheritance Crosschecks

echo "Running Tests \n";
echo "Is SmartPhone an instance of Product? " . ($phone instanceof Product ? "Yes" : "NO") . "\n";
echo "The Parent Class of SmartPhone is " . get_parent_class($phone) . "\n";
echo "The Parent Class of ElectronicItem is " . get_parent_class(ElectronicItem::class) . "\n";