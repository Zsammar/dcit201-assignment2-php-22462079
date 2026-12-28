<?php
// Full Name: Sama Ahmed || Student ID: 22462079 || QUESTION 3

declare(strict_types=1);

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/checkout.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/BankTransfer.php';

$methods = [
  new MobileMoney(Network::MTN, '0241234567'),
  new CardPayment('4111111112344332'),
  new CashPayment(),
  new BankTransfer('GCB Bank'),
];

$amount = 200.0;
$totalFees = 0.0;

foreach ($methods as $method) {
  echo checkout($method,$amount) . "\n";
  $totalFees += $method->getFee($amount);
}

printf("\n Total Fees: GHS %.2f\n", $totalFees);

echo "\n === Cases That Should Fail ===\n";
foreach (['12345', '1241234567', '02412345678'] as $badPhone) {
  try {
    new MobileMoney(Network::Telecel, $badPhone);
  } catch (InvalidArgumentException $e) {
    echo "$badPhone rejected: {$e->getMessage()}\n";
  }
}