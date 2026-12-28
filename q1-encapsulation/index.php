<?pho
declare(strict_types=1);

//Name: Nana Akua Agyeibea Asare-Boye | ID Number: 10539321 | Question 1: Encapsulation

requite_once__DIR__ . '/StudentRecord.php';
echo " Testing StudentRecord\n";

$record = new StudentRecord("10939361", " Ak Addy ");
echo "Student Record Created: {$record->getName()} (ID: {$record->studentId})\n\n";

//Valid Score Tests
echo"\nThis is a valid score:\n";
var_dump($record->addScore("DCIT 417", 87.5));
var_dump($record->addScore("DCIT 105", 42.0));
var_dump($)