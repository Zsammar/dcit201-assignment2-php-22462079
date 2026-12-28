<?php
// Full Name: Sama Ahmed || Student ID: 22462079 || QUESTION 4

declare(strict_types=1);

trait Timestampable
{
  public function stamp(string $date): string
  {
    return "Generated on $date";
  }
}