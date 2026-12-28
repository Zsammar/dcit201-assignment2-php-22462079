<?php
// Full Name: Sama Ahmed || Student ID: 22462079 || QUESTION 4

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
  if (!is_dir('output')) {
    mkdir('output');
  }

  $path = "output/$basename." . $e->getFileExtension();
  if (file_put_contents($path, $e->export($rows)) === false) {
    throw new RuntimeException("Could not save $path");
  }
  return $path;
}