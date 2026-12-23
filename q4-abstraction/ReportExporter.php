<?php
// Name: Asiedu Samuel
// Student ID: 22468429
// Question 4
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {}

    /** @param array<int, string> $columns */
    abstract protected function formatHeader(array $columns): string;

    /** @param array<string, mixed> $row */
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return 'Records: ' . $count . ' | ' . $this->stamp($this->date);
    }

    /** @param array<int, array<string, mixed>> $rows */
    final public function export(array $rows): string
    {
        $lines = [];

        if ($rows !== []) {
            $columns = array_keys($rows[0]);
            $lines[] = $this->formatHeader($columns);

            foreach ($rows as $row) {
                $lines[] = $this->formatRow($row);
            }
        } else {
            $lines[] = $this->formatHeader([]);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }
}