<?php
declare(strict_types=1);

// Name: Ackah Anthony Yamekeh | Student ID: 22472709 | Question 1

require_once __DIR__ . '/StudentRecord.php';

$student = new StudentRecord('22472709', 'Ackah Anthony Yamekeh');

try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Empty name rejected: ' . $e->getMessage() . PHP_EOL;
}

var_dump($student->addScore('DCIT 201', 85));  // true
var_dump($student->addScore('DCIT 203', 72));  // true
var_dump($student->addScore('DCIT 205', 105)); // false: above 100
var_dump($student->addScore('DCIT 201', 60));  // false: duplicate
var_dump($student->addScore('dcit201', 60));   // false: bad format

echo 'Courses: ' . $student->getCourseCount() . PHP_EOL;
echo 'Average: ' . $student->getAverage() . PHP_EOL;
echo 'DCIT 201: ' . $student->getGrade('DCIT 201') . PHP_EOL;
echo 'DCIT 999: ' . $student->getGrade('DCIT 999') . PHP_EOL;

try {
    echo $student->scores;
} catch (Error $e) {
    echo 'Blocked: ' . $e->getMessage() . PHP_EOL;
}

try {
    $student->studentId = '11111111';
} catch (Error $e) {
    echo 'Blocked: ' . $e->getMessage() . PHP_EOL;
}

try {
    new StudentRecord('123', 'Test');
} catch (InvalidArgumentException $e) {
    echo 'Bad ID rejected: ' . $e->getMessage() . PHP_EOL;
}

echo 'Name: ' . $student->getName() . PHP_EOL;
echo 'DCIT 203 score: ' . $student->getScore('DCIT 203') . PHP_EOL;

$newStudent = new StudentRecord('12345678', 'New Student');
echo 'Average with no scores: ' . $newStudent->getAverage() . PHP_EOL;
