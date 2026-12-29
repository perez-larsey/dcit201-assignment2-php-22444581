<?php
// Name: Tsakele-Larsey Perez Nii Nai
// Student ID: 22444581
// Question 2: Inheritance (Campus Shop Products)

declare(strict_types=1);

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';


// Create two food items
$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2026-01-15"
);

$food2 = new FoodItem(
    "Milk 1L",
    25.00,
    "FD-002",
    "2027-06-20"
);


// Create an electronic item
$electronic = new ElectronicItem(
    "HP Laptop",
    4500.00,
    "EL-001",
    24
);


// Create a smartphone
$phone = new SmartPhone(
    "Samsung Galaxy S25",
    6500.00,
    "SP-001",
    12,
    256
);


// Print product summaries
echo "CAMPUS SHOP PRODUCTS\n";
echo "----------------------\n\n";

echo "FOOD ITEMS\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";


echo "\nELECTRONICS\n";

echo $electronic->getSummary() . "\n";


echo "\nSMARTPHONE\n";

echo $phone->getSummary() . "\n";


// Check expiry dates
echo "\nEXPIRY CHECK\n";

$today = "2026-12-29";

echo "Jasmine Rice expired: ";

var_dump($food1->isExpired($today));

echo "Milk expired: ";

var_dump($food2->isExpired($today));


// Apply discount to smartphone
echo "\nSMARTPHONE DISCOUNT\n";

echo "Before discount:\n";

echo $phone->getSummary() . "\n";

$phone->applyDiscount(10);

echo "After 10% discount:\n";

echo $phone->getSummary() . "\n";


// Test inheritance
echo "\nINHERITANCE TEST\n";

echo "Is SmartPhone a Product? ";

var_dump($phone instanceof Product);

echo "Is SmartPhone an ElectronicItem? ";

var_dump($phone instanceof ElectronicItem);

echo "Parent class of SmartPhone: ";

echo get_parent_class($phone) . "\n";

echo "Parent class of ElectronicItem: ";

echo get_parent_class('ElectronicItem') . "\n";