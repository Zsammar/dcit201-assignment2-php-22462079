<?php
// Full Name: Sama Ahmed || Student ID: 22462079 || QUESTION 1

declare(strict_types=1);
require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('12345678', ' Ama Mensah ');
echo "Student: {$record->getName()} ({$record->studentId})\n";
echo "Average with no scores: {$record->getAverage()}\n";

// Turns the true/false result into a word
function result(bool $ok): string 
{
  return $ok ? 'added' : 'rejected';
}

echo "\n=== VALID SCORES ===\n";
echo 'DCIT 201, 85: ' . result($record->addScore('DCIT 201', 85)) . "\n";
echo 'MATH 121, 72: ' . result($record->addScore('MATH 121', 72)) . "\n";
echo 'UGRC 150, 66: ' . result($record->addScore('UGRC 150', 66)) . "\n";

echo "\n=== CASES THAT SHOULD FAIL === \n";
echo 'Score above 100: ' . result($record->addScore('DCIT 203', 105)) . "\n";
echo 'Score below 0: ' . result($record->addScore('DCIT 205', -1)) . "\n";
echo 'Duplicate course: ' . result($record->addScore('DCIT 201', 90)) . "\n";
echo 'Incorrect course code: ' . result($record->addScore('dcit201', 70)) . "\n";

echo "\nScore for DCIT 201: {$record->getScore('DCIT 201')}\n";
echo "Courses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";

echo "\n=== GRADES ===\n";
foreach (['DCIT 201', 'MATH 121', 'UGRC 150', 'STAT 111'] as $code) {
  echo "$code: {$record->getGrade($code)}\n";
}

echo "\n=== PROTECTION ===\n";
try {
    new StudentRecord('1234', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo "Incorrect ID: {$e->getMessage()}\n";
}
try {
  $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}
try {
    echo count($record->scores);
} catch (Error $e) {
    echo "Reading \$scores: {$e->getMessage()}\n";
}
try {
  $record->studentId = '22462079';
} catch (Error $e) {
    echo "Changing \$studentId: {$e->getMessage()}\n";
}