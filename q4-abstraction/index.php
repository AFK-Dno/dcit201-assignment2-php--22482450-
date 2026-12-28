// Student Name: Afadu Francis Kwabena
//Student Id: 22482450.
//Question 4

<?php
declare(strict_types=1);

require_once "CsvExporter.php";
require_once "MarkdownExporter.php";
require_once "saveReport.php";

function ask(string $question): string
{
    echo $question . ": ";
    return trim((string) fgets(STDIN));
}

$rows = [];
for ($i = 1; $i <= 3; $i++) {
    echo "--- Student $i ---" . PHP_EOL;
    $name = ask("Name");
    $score = ask("Score (0 to 100)");
    while (!is_numeric($score) || $score < 0 || $score > 100) {
        $score = ask("Enter a score from 0 to 100");
    }
    $rows[] = ["Name" => $name, "Score" => (float) $score];
}

$date = date("Y-m-d");
$exporters = [
    new CsvExporter("Lab Scores", $date),
    new MarkdownExporter("Lab Scores", $date),
];

foreach ($exporters as $exporter) {
    echo PHP_EOL . $exporter->export($rows);
    echo "Saved to " . saveReport($exporter, $rows, "lab_scores") . PHP_EOL;
}

try {
    new ReportExporter("Test", $date);
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}