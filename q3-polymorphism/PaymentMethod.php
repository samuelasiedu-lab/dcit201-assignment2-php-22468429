<?php
// Name: Asiedu Samuel
// Student ID: 22468429
// Question 3
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}