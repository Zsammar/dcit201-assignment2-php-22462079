<?php
// Full Name: Sama Ahmed || Student ID: 22462079 || QUESTION 2

declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
  public function __construct(string $name, float $price, string $sku, private string $expiryDate)
  {
    parent::__construct($name, $price, $sku);

    // Re-formatting must give the same text, so 2026-02-30 is rejected
    $date = DateTimeImmutable::createFromFormat('Y-m-d', $expiryDate);
    if ($date === false || $date->format('Y-m-d') !== $expiryDate) {
      throw new InvalidArgumentException('Expiry date must be in Y-m-d format.');
    }
  }

  // Y-m-d strings sort in date order; an item is still good on its expiry date.
  public function isExpired(string $today) : bool 
  {
    return $today > $this->expiryDate; 
  }

  public function getSummary(): string
  {
    return parent::getSummary() . " | Expires: {$this->expiryDate}";
  }
}