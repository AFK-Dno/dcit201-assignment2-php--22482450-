// Student Name: Afadu Francis Kwabena
//Student Id: 22482450.
//Question 1

<?php
declare(strict_types=1);

require_once "StudentRecord.php";

function ask(string $question): string
{
    echo $question . ": ";
    return trim((string) fgets(STDIN));
}

function askNumber(string $question): float
{
    $value = ask($question);
    while (!is_numeric($value)) {
        $value = ask("Please enter a number");
    }
    return (float) $value;
}

function show(string $action, bool $success): void
{
    echo $action . ": " . ($success ? "ADDED" : "REJECTED") . PHP_EOL;
}

echo "=== Automatic tests ===" . PHP_EOL;
$test = new StudentRecord("11223344", "Ama Mensah");
show("DCIT 201, 85", $test->addScore("DCIT 201", 85));
show("MATH 101, 72", $test->addScore("MATH 101", 72));
show("Score above 100", $test->addScore("DCIT 203", 120));
show("Duplicate course", $test->addScore("DCIT 201", 60));
show("Bad course code", $test->addScore("dcit201", 60));
echo "Average: " . $test->getAverage() . PHP_EOL;
echo "DCIT 201 grade: " . $test->getGrade("DCIT 201") . PHP_EOL;
echo "STAT 111 grade: " . $test->getGrade("STAT 111") . PHP_EOL;

try {
    $test->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}
try {
    echo $test->scores;
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}
try {
    $test->studentId = "99999999";
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . "=== Your turn ===" . PHP_EOL;
$student = null;
while ($student === null) {
    try {
        $student = new StudentRecord(ask("Student ID (8 digits)"), ask("Name"));
    } catch (InvalidArgumentException $e) {
        echo $e->getMessage() . PHP_EOL;
    }
}

$code = ask("Course code (or done)");
while ($code !== "done") {
    $score = askNumber("Score");
    show($code, $student->addScore($code, $score));
    echo "Grade: " . $student->getGrade($code) . PHP_EOL;
    $code = ask("Course code (or done)");
}

echo $student->getName() . " took " . $student->getCourseCount() . " course(s)" . PHP_EOL;
echo "Average: " . $student->getAverage() . PHP_EOL;