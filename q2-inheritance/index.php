<?php
// Name: Asiedu Samuel
// Student ID: 22468429
// Question 2
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-23';

$rice = new FoodItem('Jasmine Rice 5kg', 120.0, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 28.0, 'FD-002', '2026-11-15');
$kettle = new ElectronicItem('Electric Kettle', 260.0, 'EL-010', 12);
$phone = new SmartPhone('Galaxy A55', 3800.0, 'PH-101', 24, 256);

echo $rice->getFoodSummary() . ' | Expired: ' . ($rice->isExpired($today) ? 'yes' : 'no') . "\n";
echo $milk->getFoodSummary() . ' | Expired: ' . ($milk->isExpired($today) ? 'yes' : 'no') . "\n";
echo $kettle->getElectronicSummary() . "\n";
echo $phone->getPhoneSummary() . "\n";

$phone->applyDiscount(10.0);
echo 'After 10% discount: ' . $phone->getPhoneSummary() . "\n";

echo 'instanceof Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo 'get_parent_class: ' . get_parent_class($phone) . "\n";