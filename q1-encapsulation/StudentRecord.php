<?php
// Name: Asiedu Samuel
//  Student ID: 22468429
//  Question 1
declare(strict_types=1);

class StudentRecord
{
    /** @var array<string, float> */
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException("Student ID must be 8 digits, got '{$studentId}'.");
        }

        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $cleanName = trim($name);
        if ($cleanName === '') {
            throw new InvalidArgumentException('Student name cannot be blank.');
        }

        $this->name = $cleanName;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        // Expect format like "DCIT 201"
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) {
            return false;
        }

        if ($score < 0.0 || $score > 100.0) {
            return false;
        }

        if (isset($this->scores[$courseCode])) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0.0;
        }

        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!isset($this->scores[$courseCode])) {
            return 'N/A';
        }

        $mark = $this->scores[$courseCode];

        return match (true) {
            $mark >= 80.0 => 'A',
            $mark >= 75.0 => 'B+',
            $mark >= 70.0 => 'B',
            $mark >= 65.0 => 'C+',
            $mark >= 60.0 => 'C',
            $mark >= 55.0 => 'D+',
            $mark >= 50.0 => 'D',
            $mark >= 45.0 => 'E',
            default => 'F',
        };
    }
}