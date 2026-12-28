<?php
// Name: Albert Nagotey | Student ID: 224900079 | Question 2
declare(strict_types=1);

require __DIR__ . '/products.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-11-01');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000, 'EL-002', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = '2026-12-28';
foreach ([$rice, $milk] as $food) {
    echo "{$food->getSku()} expired on $today? " . ($food->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
}

$phone->applyDiscount(10);
echo "After 10% off: {$phone->getSummary()}\n";
echo "New price: {$phone->getPrice()}\n";

echo 'SmartPhone instanceof Product: ' . ($phone instanceof Product ? 'true' : 'false') . PHP_EOL;
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . PHP_EOL;
echo 'Parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . PHP_EOL;
