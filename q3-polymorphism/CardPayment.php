<?php
// Full Name: Sama Ahmed || Student ID: 22462079 || QUESTION 3

declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
  public function __construct(private string $cardNumber)
  {
  }
    public function getName(): string
  {
     return 'Card ending ' . substr($this->cardNumber, -4); // substr with -4 removes the last four characters
  }

  public function getFee(float $amount): float
  {
    return round($amount * 0.025, 2);
  }
}
