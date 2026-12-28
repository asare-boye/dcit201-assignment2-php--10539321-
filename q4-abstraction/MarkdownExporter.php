<?php
declare(strict_types=1);

//Name: Nana Akua Agyeibea Asare-Boye | ID Number: 10539321 | Question 4: Abstraction

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $heading = "# {$this->title}\n\n";
        $headerRow = '| ' . implode(' | ', $columns) . ' |';
        $separatorRow = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return $heading .$headerRow . "\n" . $separatorRow;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_values($row)) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return "\n*" . parent::formatFooter($count) . "*";
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}