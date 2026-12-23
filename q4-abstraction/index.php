<?php
// Name: Asiedu Samuel
// Student ID: 22468429
// Question 4
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

/** @param array<int, array<string, mixed>> $rows */
function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDir = __DIR__ . '/output';
    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0777, true);
    }

    $filename = $outputDir . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($filename, $e->export($rows));

    return 'output/' . $basename . '.' . $e->getFileExtension();
}

$scores = [
    ['Student' => 'Asiedu Samuel', 'Course' => 'DCIT 201', 'Score' => 84],
    ['Student' => 'Ama Mensah', 'Course' => 'DCIT 201', 'Score' => 78],
    ['Student' => 'Kwame Boateng', 'Course' => 'DCIT 201', 'Score' => 91],
];

$csv = new CsvExporter('Lab Scores', '2026-12-23');
$md = new MarkdownExporter('Lab Scores', '2026-12-23');

$csvOutput = $csv->export($scores);
$mdOutput = $md->export($scores);

echo "--- CSV ---\n" . $csvOutput;
echo "--- Markdown ---\n" . $mdOutput;

$csvPath = saveReport($csv, $scores, 'lab-scores');
$mdPath = saveReport($md, $scores, 'lab-scores');

echo "Saved CSV: {$csvPath}\n";
echo "Saved Markdown: {$mdPath}\n";

try {
    // @phpstan-ignore-next-line
    new ReportExporter('Test', '2026-12-23');
} catch (Error $e) {
    echo 'Abstract instantiation blocked: ' . $e->getMessage() . "\n";
}