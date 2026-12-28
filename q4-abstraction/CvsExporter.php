// Student Name: Afadu Francis Kwabena
//Student Id: 22482450.
//Question 4

<?php
declare(strict_types=1);

require_once "ReportExporter.php";

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        $values = [];
        foreach ($row as $value) {
            $values[] = $this->escape((string) $value);
        }
        return implode(",", $values);
    }

    public function getFileExtension(): string
    {
        return "csv";
    }

    private function escape(string $text): string
    {
        if (str_contains($text, ",") || str_contains($text, '"')) {
            return '"' . str_replace('"', '""', $text) . '"';
        }
        return $text;
    }
}