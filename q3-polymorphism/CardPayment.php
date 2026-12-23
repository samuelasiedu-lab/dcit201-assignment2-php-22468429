<?php
// Name: Asiedu Samuel
// Student ID: 22468429
// Question 3
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber) {}

    public function getName(): string
    {
        $digits = preg_replace('/\D/', '', $this->cardNumber) ?? '';
        $last4 = substr($digits, -4);
        return "Card ending in {$last4}";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}