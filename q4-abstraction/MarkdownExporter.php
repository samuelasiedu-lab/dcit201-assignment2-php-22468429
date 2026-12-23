<?php
// Name: Asiedu Samuel
// Student ID: 22468429
// Question 4
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $heading = "# {$this->title}\n\n";
        if ($columns === []) {
            return $heading . '| No data |' . "\n" . '| --- |';
        }

        $headerLine = '| ' . implode(' | ', $columns) . ' |';
        $dividerLine = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return $heading . $headerLine . "\n" . $dividerLine;
    }

    protected function formatRow(array $row): string
    {
        $cells = array_map(static fn($value): string => (string) $value, array_values($row));
        return '| ' . implode(' | ', $cells) . ' |';
    }
}