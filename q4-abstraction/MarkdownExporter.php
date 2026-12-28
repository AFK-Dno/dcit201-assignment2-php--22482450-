// Student Name: Afadu Francis Kwabena
//Student Id: 22482450.
//Question 4

<?php
declare(strict_types=1);

require_once "ReportExporter.php";

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $divider = "|" . str_repeat(" --- |", count($columns));

        return "# " . $this->title . PHP_EOL . PHP_EOL
            . $this->formatRow($columns) . PHP_EOL . $divider;
    }

    protected function formatRow(array $row): string
    {
        $values = [];
        foreach ($row as $value) {
            $values[] = str_replace("|", "\\|", (string) $value);
        }
        return "| " . implode(" | ", $values) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}