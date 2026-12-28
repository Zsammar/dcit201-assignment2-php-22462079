<?php
// Full Name: Sama Ahmed || Student ID: 22462079 || QUESTION 3

declare(strict_types=1);

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
  public function __construct( private Network $network, private string $phone)
  {
    // 0 followed by 9 digits
    if (!preg_match('/^0\d{9}$/D', $phone)) {
      throw new InvalidArgumentException('Phone number must be 10 digits starting with a 0.');
    }
  }

  public function getName(): string
  {
    return "{$this->network->value} Mobile Money";
  }

  public function getFee(float $amount): float
  {
    return round($amount * 0.01, 2);
  }
}