// Student Name: Afadu Francis Kwabena
//Student Id: 22482450.
//Question 4

<?php
declare(strict_types=1);

require_once "Exportable.php";
require_once "Timestampable.php";

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date)
    {
    }

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: " . $count . PHP_EOL . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = count($rows) > 0 ? array_keys($rows[0]) : [];
        $output = $this->formatHeader($columns) . PHP_EOL;

        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . PHP_EOL;
        }

        return $output . PHP_EOL . $this->formatFooter(count($rows)) . PHP_EOL;
    }
}