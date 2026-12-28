<?php
// Full Name: Sama Ahmed || Student ID: 22462079 || QUESTION 4

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
  public function formatHeader(array $columns): string
  {
    return $this->formatRow($columns);
  }

  public function formatRow(array $row): string
  {
    $values = [];
    foreach ($row as $value) {
      $text = (string) $value;
      // separating values with comma

      if (strpbrk($text, ",\"\r\n") !== false) {
        $text = '"' . str_replace('"', '""', $text) . '"';
      }
      $values[] = $text;
  }
  return implode(',', $values);
}

public function getFileExtension(): string
{
  return 'csv';
}
}