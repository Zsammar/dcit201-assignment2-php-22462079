<?php
// Full Name: Sama Ahmed || Student ID: 22462079 || QUESTION 4

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
  public function formatHeader(array $columns): string
  {
    $separator = array_fill(0, count($columns), '----');

    return "# {$this->title}\n\n" . $this->formatRow($columns) . "\n" . $this->formatRow($separator);
  }

  public function formatRow(array $row): string
  {
    $values = [];
    foreach ($row as $value) {
      // '|' would start a table
      $values[] = str_replace('|', '\|', (string) $value);
    }
    return '| ' . implode(' | ', $values) . ' |';
  }
  
  // a blank line keeps the footer outside the table

  public function formatFooter(int $count): string
  {
    return "\n" . parent::formatFooter($count);
  }

  public function getFileExtension(): string
  {
    return 'md';
  }
}