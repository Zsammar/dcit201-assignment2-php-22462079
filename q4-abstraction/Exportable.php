<?php
// Full Name: Sama Ahmed || Student ID: 22462079 || QUESTION 4

declare(strict_types=1);

interface Exportable
{
  public function export(array $rows): string;
  public function getFileExtension(): string;
}