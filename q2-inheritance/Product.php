<?php
// Full Name: Sama Ahmed || Student ID: 22462079 || QUESTION 2

declare(strict_types=1);

class Product
{
  public function __construct(
    protected string $name,
    protected float $price,
    private string $sku
  ) {
  }

  final public function getSku(): string
  {
    return $this->sku;
  }

  final public function getPrice(): float
  {
    return $this->price;
  }

  // not final since the subclasses extend it
  public function getSummary(): string
  {
    return "{$this->name} ({$this->sku}) - GHS " . number_format($this->price, 2);
  }

  // subclasses inherit this and cannot rewrite
  final public function applyDiscount(float $percent): void
  {
    if ($percent < 0 || $percent > 100) {
      throw new InvalidArgumentException('Discount must be between 0 and 100');
    }
    $this->price = round($this->price * (1 - $percent / 100), 2);
  }
}