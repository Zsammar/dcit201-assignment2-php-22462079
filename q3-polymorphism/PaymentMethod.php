<?php
// Full Name: Sama Ahmed || Student ID: 22462079 || QUESTION 3

declare(strict_types=1);

interface PaymentMethod
{
public function getName(): string;
public function getFee(float $amount): float;
}