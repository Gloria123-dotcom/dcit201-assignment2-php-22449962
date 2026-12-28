<?php
declare(strict_types=1);
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';
$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Milk 1L', 25, 'FD-002', '2026-10-01');
$elec = new ElectronicItem('Router', 450, 'EL-010', 12);
$phone = new SmartPhone('Galaxy A56', 3800, 'SP-101', 24, 256);
echo $rice->getSummaryWithExpiry() . "\n" . $milk->getSummaryWithExpiry() . "\n" . $elec->getWarrantySummary() . "\n" . $phone->getPhoneSummary() . "\n";
echo "Rice expired: " . ($rice->isExpired('2026-12-28') ? 'yes' : 'no') . " | Milk expired: " . ($milk->isExpired('2026-12-28') ? 'yes' : 'no') . "\n";
$phone->applyDiscount(10);
echo "Discounted phone: " . $phone->getPhoneSummary() . "\n";
echo "instanceof Product: " . ($phone instanceof Product ? 'yes' : 'no') . " | parent: " . get_parent_class($phone) . "\n";
