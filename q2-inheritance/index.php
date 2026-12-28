<?php
// Full Name: Sama Ahmed || Student ID: 22462079 || QUESTION 2

declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-12-31');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-01-15');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('iPhone 15', 8000, 'PH-001', 24, 256);

echo "=== SUMMARIES ===\n";
foreach ([$rice, $milk, $kettle, $phone] as $product) {
  echo $product->getSummary() . "\n";
}

// A fixed date gives the same output on every run
$today = '2026-12-27';
echo "\n=== Expiry Check On $today ===\n";
foreach ([$rice, $milk] as $food) {
  echo $food->getSku() . ': ' . ($food->isExpired($today) ? 'expired' : 'not expired') . "\n";
}

echo "\n=== 10% Discount On The Phone ===\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";
echo 'New Price: ' . number_format($phone->getPrice(), 2) . "\n";

echo "\n=== Cases That Should Fail ===\n";
try {
  $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
  echo $e->getMessage() . "\n";
}
try {
  new FoodItem('Bread', 15, 'FD-003', '2026-02-30');
} catch (InvalidArgumentException $e) {
  echo $e->getMessage() . "\n";
}

echo "\n=== Is A SmartPhone A Product? ===\n";
echo 'instanceof Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . "\n";