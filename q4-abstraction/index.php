<?php
// Full Name: Sama Ahmed || Student ID: 22462079 || QUESTION 4

declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkDownExporter.php';
require_once __DIR__ . '/saveReport.php';

// creating an output folder
chdir(__DIR__);

$rows = [
  ['Student ID' => '12345678', 'Name' => 'Ama Mensah', 'Lab Score' => '19'],
  ['Student ID' => '23456789', 'Name' => 'Yaa Boateng', 'Lab Score' => '16'],
  ['Student ID' => '34567890', 'Name' => 'Kofi Addo', 'Lab Score' => '20']
];

$exporters = [
  new CsvExporter('DCIT 201 Lab Scores', '2026-12-27'),
  new MarkDownExporter('DCIT 201 Lab Scores', '2026-12-27'),
];

foreach ($exporters as $exporter) {
  echo $exporter->export($rows);
  echo 'Saved to: ' . saveReport($exporter, $rows, 'lab-scores') . "\n";
}

echo "=== Cases That Should Fail ===\n";
try {
  new ReportExporter('Test', '2026-12-27');
} catch (Error $e) {
     echo $e->getMessage() . "\n";
}
try {
    $exporters[0]->export([]);
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}
