<?php
// Name: Asiedu Samuel
// Student ID: 22468429
// Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$student = new StudentRecord('22468429', '  Asiedu Samuel  ');
echo "Record: {$student->getName()} ({$student->studentId})\n";

// Valid scores
$ok1 = $student->addScore('DCIT 201', 82.5);
$ok2 = $student->addScore('DCIT 209', 71.0);
echo "Added DCIT 201: " . ($ok1 ? 'yes' : 'no') . "\n";
echo "Added DCIT 209: " . ($ok2 ? 'yes' : 'no') . "\n";

// Invalid entries that should return false
echo "Score > 100 rejected: " . ($student->addScore('STAT 223', 104.0) ? 'no' : 'yes') . "\n";
echo "Duplicate rejected: " . ($student->addScore('DCIT 201', 90.0) ? 'no' : 'yes') . "\n";
echo "Bad code rejected: " . ($student->addScore('dcit201', 75.0) ? 'no' : 'yes') . "\n";

// Totals and grades
echo "Courses: " . $student->getCourseCount() . "\n";
echo "Average: " . $student->getAverage() . "\n";
echo "DCIT 201 grade: " . $student->getGrade('DCIT 201') . "\n";
echo "DCIT 209 grade: " . $student->getGrade('DCIT 209') . "\n";
echo "ECON 201 grade: " . $student->getGrade('ECON 201') . "\n";

// Checks that should throw/block
try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name caught: " . $e->getMessage() . "\n";
}

try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Scores blocked: " . $e->getMessage() . "\n";
}

try {
    $student->studentId = '11112222';
} catch (Error $e) {
    echo "ID change blocked: " . $e->getMessage() . "\n";
}