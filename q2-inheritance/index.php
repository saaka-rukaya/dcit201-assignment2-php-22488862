<?php
declare(strict_types=1);

// Name: Rukaya Saaka
// Student ID: 22488862
// Question 2: Inheritance Testing

require_once 'Product.php';

echo "===== PRODUCT INHERITANCE TEST =====\n\n";

// Testing FoodItem
$food1 = new FoodItem("Milk", 25.00, "FD001", "2026-12-20");
$food2 = new FoodItem("Rice", 100.00, "FD002", "2027-12-20");

echo "FOOD ITEMS:\n";
echo $food1->getFoodSummary() . "\n";
echo "Is Milk expired? ";
var_dump($food1->isExpired("2026-12-27"));

echo $food2->getFoodSummary() . "\n";
echo "Is Rice expired? ";
var_dump($food2->isExpired("2026-12-27"));

// Testing ElectronicItem
echo "\nELECTRONIC ITEM:\n";
$electronic = new ElectronicItem("Laptop", 5000.00, "EL001", 24);
echo $electronic->getElectronicSummary() . "\n";

// Testing SmartPhone
echo "\nSMARTPHONE:\n";
$phone = new SmartPhone("Samsung Galaxy", 4000.00, "SP001", 12, 256);
echo $phone->getPhoneSummary() . "\n";

// Testing inherited discount
echo "\nAPPLYING DISCOUNT:\n";
$phone->applyDiscount(10);
echo "Phone price after 10% discount: GHS " . number_format($phone->getPrice(), 2) . "\n";

// Testing inheritance relationships
echo "\nINHERITANCE CHECKS:\n";
echo "Is SmartPhone a Product? ";
var_dump($phone instanceof Product);

echo "Is SmartPhone an ElectronicItem? ";
var_dump($phone instanceof ElectronicItem);

echo "SmartPhone parent class: " . get_parent_class($phone) . "\n";

