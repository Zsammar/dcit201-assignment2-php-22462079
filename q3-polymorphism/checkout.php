<?php
// Full Name: Sama Ahmed || Student ID: 22462079 || QUESTION 3

declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

// no use of if, swtich or instanceof 
function checkout(PaymentMethod $method, float $amount): string
{
  $fee = $method->getFee($amount);

  return sprintf(
      'Amount: GHS %.2f | Method: %s | Fee: GHS %.2f  | Total: GHS %.2f',
      $amount,
      $method->getName(),
      $fee,
      $amount + $fee
  );
}