<?php
declare(strict_types=1);
// Name: Ackah Anthony Yamekeh | ID: 22472709 | Question 2

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-12-01');
$tv = new ElectronicItem('LED TV 43 inch', 2500, 'EL-001', 24);
$phone = new SmartPhone('Samsung A24', 2000, 'PH-001', 12, 128);

foreach ([$rice, $milk, $tv, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = '2026-12-28';
echo 'Rice expired? ' . ($rice->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
echo 'Milk expired? ' . ($milk->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;

$phone->applyDiscount(10);
echo 'After discount: ' . $phone->getSummary() . PHP_EOL;

echo 'Phone is a Product? ' . ($phone instanceof Product ? 'Yes' : 'No') . PHP_EOL;
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . PHP_EOL;
echo 'Parent of ElectronicItem: ' . get_parent_class('ElectronicItem') . PHP_EOL;
