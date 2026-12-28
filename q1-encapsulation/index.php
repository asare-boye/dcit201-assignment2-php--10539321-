<?php
declare(strict_types=1);

//Name: Nana Akua Agyeibea Asare-Boye | ID Number: 10539321 | Question 1: Encapsulation

require_once __DIR__ . '/StudentRecord.php';
echo " Testing StudentRecord\n";

$record = new StudentRecord("10939361", " Ak Addy ");
echo "Student Record Created: {$record->getName()} (ID: {$record->studentId})\n\n";

//Valid Scores Testing
echo"\nThis is a valid score:\n";
var_dump($record->addScore("DCIT 417", 87.5));
var_dump($record->addScore("DCIT 105", 42.0));
var_dump($record->addScore("UGRC 201", 63.3));

//Invalid Input Testing

echo "\nThis is an invalid score:\n";
var_dump($record->addScore("DCIT 317", -5.0));
var_dump($record->addScore("DCIT 105", 92.0 ));
var_dump($record->addScore("ugrc 102", 100.0));

//Testing for Stats and Grades

echo "\nThe number of courses taken is " . $record->getCourseCount() . "\n";
echo "The student's average score is " . $record->getAverage() . "\n";
echo "The Grade for DCIT 417 is " . $record->getGrade("DCIT 417") . "\n";
echo "The Grade for DCIT 105 is " . $record->getGrade("DCIT 105") . "\n";
echo "The Grade for DCIT 201 is " . $record->getGrade("DCIT 201") . "\n";
echo "The Grade for ECONS 111 is " . $record->getGrade("ECON 111") . "\n";

//Conducting Validation Checks
echo "Testing Encapsulation:\n";

try {
    $record->setName(' ');
}catch (IvalidArgumentException $e){
    echo "No Student Name was provided.\n" . $e->getMessage() . "\n";
}

try {
    $data = $record->scores;
}catch (Error $e){
    echo "Attempting to access private data.\n" . $e->getMessage() . "\n";
}

try {
    $record->studentId = "111829890801";
}catch (Error $e){
    echo"Invalid Student ID.\n" . $e->getMessage() . "\n";
}

