<?php
declare(strict_types=1);

// Name: Rukaya Saaka
// Student ID: 22488862
// Question 1: Encapsulation Testing

require_once 'StudentRecord.php';

echo "===== STUDENT ACADEMIC RECORD =====\n";

$student = new StudentRecord("22488862", "Rukaya Saaka");

echo "Student Name: " . $student->getName() . "\n";
echo "Student ID: " . $student->studentId . "\n\n";

// Adding valid scores
echo "Adding Scores:\n";

echo "DCIT 201: ";
var_dump($student->addScore("DCIT 201", 85));

echo "MATH 121: ";
var_dump($student->addScore("MATH 121", 78));

echo "STAT 111: ";
var_dump($student->addScore("STAT 111", 72));

// Testing invalid score
echo "\nTesting invalid score (120):\n";
var_dump($student->addScore("DCIT 103", 120));

// Testing duplicate course
echo "\nTesting duplicate course:\n";
var_dump($student->addScore("DCIT 201", 90));

// Testing badly formatted course code
echo "\nTesting badly formatted course code:\n";
var_dump($student->addScore("dcit201", 80));

// Average and course count
echo "\nCourse Count: " . $student->getCourseCount() . "\n";
echo "Average: " . $student->getAverage() . "\n";

// Display grades
echo "\nGrades:\n";
echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "MATH 121: " . $student->getGrade("MATH 121") . "\n";
echo "STAT 111: " . $student->getGrade("STAT 111") . "\n";
echo "DCIT 103: " . $student->getGrade("DCIT 103") . "\n";

// Testing empty name
echo "\nTesting empty name:\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Testing private scores
echo "\nTesting private scores:\n";

try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Error: Cannot access private scores from outside.\n";
}

// Testing readonly student ID
echo "\nTesting readonly student ID:\n";

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Error: Cannot change readonly student ID.\n";
}

echo "\n===== END OF TEST =====\n";
