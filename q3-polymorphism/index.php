<?php
declare(strict_types=1);

// Name: Rukaya Saaka
// Student ID: 22488862
// Question 3: Polymorphism Testing

require_once 'Payment.php';

echo "===== PAYMENT POLYMORPHISM TEST =====\n\n";

$amount = 200.00;

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB")
];

foreach ($payments as $payment) {
    echo checkout($payment, $amount) . "\n";
}

// Calculate total fees
$totalFees = 0;

foreach ($payments as $payment) {
    $totalFees += $payment->getFee($amount);
}

echo "\nTotal fees for all payment methods: GHS "
    . number_format($totalFees, 2) . "\n";

// Testing invalid phone number
echo "\nTESTING INVALID PHONE NUMBER:\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
    echo checkout($invalidPayment, $amount);
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\n===== END OF TEST =====\n";
