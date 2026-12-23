<?php
// Name: Asiedu Samuel
// Student ID: 22468429
// Question 3
declare(strict_types=1);

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        'Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f',
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

$methods = [
    new MobileMoney(Network::MTN, '0245511234'),
    new CardPayment('4111222233334444'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.0;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo sprintf("Total fees: GHS %.2f\n", $totalFees);

try {
    new MobileMoney(Network::Telecel, '245511234');
} catch (InvalidArgumentException $e) {
    echo 'Invalid MoMo blocked: ' . $e->getMessage() . "\n";
}