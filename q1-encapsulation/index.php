<?php
// Name: Stella Eshun | Student ID: 22438728 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord("22438728", "  Stella Eshun  ");
echo "Name: " . $record->getName() . PHP_EOL;

echo "Add DCIT 201: " . var_export($record->addScore("DCIT 201", 85), true) . PHP_EOL;
echo "Add MATH 223: " . var_export($record->addScore("MATH 223", 72), true) . PHP_EOL;
echo "Add STAT 111: " . var_export($record->addScore("STAT 111", 64), true) . PHP_EOL;
echo "Score above 100: " . var_export($record->addScore("DCIT 203", 105), true) . PHP_EOL;
echo "Duplicate course: " . var_export($record->addScore("DCIT 201", 90), true) . PHP_EOL;
echo "Bad course code: " . var_export($record->addScore("dcit201", 70), true) . PHP_EOL;

echo "DCIT 201 score: " . $record->getScore("DCIT 201") . PHP_EOL;
echo "Course count: " . $record->getCourseCount() . PHP_EOL;
echo "Average: " . $record->getAverage() . PHP_EOL;

foreach (["DCIT 201", "MATH 223", "STAT 111", "UGRC 150"] as $code) {
    echo "Grade for $code: " . $record->getGrade($code) . PHP_EOL;
}

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}

try {
    new StudentRecord("123", "Test Student");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}

try {
    var_dump($record->scores);
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = "99999999";
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}