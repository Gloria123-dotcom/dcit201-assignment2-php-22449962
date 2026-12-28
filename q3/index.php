<?php
declare(strict_types=1);
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';
$methods = [new MobileMoney(Network::MTN, '0244123456'), new CardPayment('4111222233334444'), new CashPayment(), new BankTransfer('GCB')];
$fees = 0.0;
foreach ($methods as $m) { echo checkout($m, 200) . "\n"; $fees += $m->getFee(200); }
echo "Total fees: " . number_format($fees, 2) . "\n";
try { new MobileMoney(Network::Telecel, '12345'); } catch (InvalidArgumentException $e) { echo "Invalid MoMo rejected\n"; }
