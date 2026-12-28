<?php
// Full Name: Sama Ahmed || Student ID: 22462079 || QUESTION 4

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ .'/Timestampable.php';

abstract class ReportExporter implements Exportable
{
  use Timestampable;

  public function __construct(
    protected string $title,
    protected string $date
  ) {
  }

  abstract public function formatHeader(array $columns): string;
  abstract public function formatRow(array $row): string;
  
  public function formatFooter(int $count): string
  {
    return "Records: $count. " . $this->stamp($this->date);
  }

  final public function export(array $rows): string
  {
    if ($rows === []) {
      throw new InvalidArgumentException('There are no rows to export');
    }

    $lines = [$this->formatHeader(array_keys($rows[array_key_first($rows)]))];
    foreach ($rows as $row) {
      $lines[] = $this->formatRow($row);
    }

    $lines[] = $this->formatFooter(count($rows));

    return implode("\n", $lines) . "\n";
  }
}