<?php
// Name: Asiedu Samuel
// Student ID: 22468429
// Question 2
declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getFoodSummary(): string
    {
        return $this->getSummary() . " [Expires: {$this->expiryDate}]";
    }
}