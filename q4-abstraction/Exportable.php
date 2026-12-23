<?php
// Name: Asiedu Samuel
// Student ID: 22468429
// Question 4
declare(strict_types=1);

interface Exportable
{
    /** @param array<int, array<string, mixed>> $rows */
    public function export(array $rows): string;

    public function getFileExtension(): string;
}