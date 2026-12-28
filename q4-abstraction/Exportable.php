// Student Name: Afadu Francis Kwabena
//Student Id: 22482450.
//Question 4

<?php
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}