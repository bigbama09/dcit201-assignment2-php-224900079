<?php
// Name: Albert Nagotey | Student ID: 224900079 | Question 1
declare(strict_types=1);

require __DIR__ . '/StudentRecord.php';

function show(string $label, bool $added): void
{
    echo $label . ': ' . ($added ? 'added' : 'rejected') . PHP_EOL;
}

$record = new StudentRecord('12345678', '  Ama Mensah  ');
echo "Record: {$record->studentId}, {$record->getName()}\n";
echo "Average with no scores: {$record->getAverage()}\n";

show('DCIT 201 = 85', $record->addScore('DCIT 201', 85));
show('DCIT 203 = 72.5', $record->addScore('DCIT 203', 72.5));
show('MATH 223 = 44', $record->addScore('MATH 223', 44));
show('DCIT 205 = 105 (above 100)', $record->addScore('DCIT 205', 105));
show('DCIT 205 = -1 (below 0)', $record->addScore('DCIT 205', -1));
show('DCIT 201 = 90 (duplicate)', $record->addScore('DCIT 201', 90));
show('dcit201 = 60 (bad code)', $record->addScore('dcit201', 60));

echo "Score for DCIT 203: {$record->getScore('DCIT 203')}\n";
echo "Courses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}\n";
}

try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    $record->scores['DCIT 205'] = 100.0;
} catch (Error $e) {
    echo "Outside access: {$e->getMessage()}\n";
}

try {
    $record->studentId = '87654321';
} catch (Error $e) {
    echo "Change ID: {$e->getMessage()}\n";
}
