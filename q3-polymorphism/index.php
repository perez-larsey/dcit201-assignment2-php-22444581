<?php
// Name: Tsakele-Larsey Perez Nii Nai
// Student ID: 22444581
// Question 3: Polymorphism (Checkout Payment Methods)

declare(strict_types=1);

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'checkout.php';


// Create payment methods
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4532123412345678"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200.00;

$totalFees = 0;


// Process payments
echo "CAMPUS SHOP CHECKOUT\n";
echo "----------------------\n\n";

foreach ($payments as $payment) {

    echo checkout($payment, $amount);

    $totalFees += $payment->getFee($amount);

    echo "----------------------\n";
}


// Display total fees
echo "\nTOTAL FEES COLLECTED\n";

echo "GHS " . number_format($totalFees, 2) . "\n";


// Test invalid mobile money number
echo "\nTESTING INVALID MOBILE MONEY NUMBER\n";

try {

    $invalidPayment = new MobileMoney(
        Network::MTN,
        "241234567"
    );

} catch (InvalidArgumentException $e) {

    echo "Error: " . $e->getMessage() . "\n";

}