<?php
declare(strict_types=1);

//Name: Nana Akua Agyeibea Asare-Boye | ID Number: 10539321 | Question 4: Abstraction

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';
    if (!is_dir($dir)) {
        mkdir($dir, 0676, true);
    }

    $filePath = $dir . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($filePath, $e->export($rows));

    return $filePath;

}

$labScores = [
    ['Student ID' => '11110000', 'Name' => 'Hulk Hogan', 'Lab 1' => 13, 'Lab 2' => 18],
    ['Student ID' => '22200088', 'Name' => 'Jake Perelta', 'Lab 1' => 16, 'Lab 2' => 20],
    ['Student ID' => '12349876', 'Name' => 'Amy Santiago', 'Lab 1' => 9, 'Lab 2' => 11],
];

$date = "2026-12-17";
$csvExporter = new CsvExporter("DCIT 201 Lab Scores", $date);
$mdExporter = new MarkdownExporter("DCIT 201 Lab Scores", $date);

echo "CSV Output\n";
echo $csvExporter->export($labScores) . "\n";

echo "Markdown Output\n";
echo $mdExporter->export($labScores) . "\n";

$csvPath = saveReport($csvExporter, $labScores, "lab_scores");
$mdPath = saveReport($mdExporter, $labScores, "lab_scores");

echo "CSV report is saved to {$csvPath}\n";
echo "Markdown report is saved to {$mdPath}\n";

try{
    $abstractTest = new ReportExporter("Test", $date);
}catch (Error $e) {
    echo"Instantiating Abstract Class Error: " . $e->getMessage() . "\n"; 
}