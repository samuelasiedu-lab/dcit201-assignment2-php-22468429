<?php
// Name: Asiedu Samuel
// Student ID: 22468429
// Question 4
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}