<?php
// Name: Stella Eshun | Student ID: 22438728 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk 1L", 25, "FD-002", "2026-11-15");
$kettle = new ElectronicItem("Electric Kettle", 180, "EL-001", 12);
$phone = new SmartPhone("Galaxy Phone", 3500, "PH-001", 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = "2026-12-26";
echo "Rice expired: " . var_export($rice->isExpired($today), true) . PHP_EOL;
echo "Milk expired: " . var_export($milk->isExpired($today), true) . PHP_EOL;

$phone->applyDiscount(10);
echo "After 10% discount: " . $phone->getSummary() . PHP_EOL;

echo "SmartPhone is a Product: " . var_export($phone instanceof Product, true) . PHP_EOL;
echo "Parent of SmartPhone: " . get_parent_class($phone) . PHP_EOL;
echo "Parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . PHP_EOL;