<?php
// Name: Tsakele-Larsey Perez Nii Nai
// Student ID: 22444581
// Question 3: Polymorphism (Checkout Payment Methods)

declare(strict_types=1);

require_once 'PaymentMethod.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);

    $total = $amount + $fee;

    return
        "Payment Method: " . $method->getName() . "\n" .
        "Amount: GHS " . number_format($amount, 2) . "\n" .
        "Fee: GHS " . number_format($fee, 2) . "\n" .
        "Total: GHS " . number_format($total, 2) . "\n";
}