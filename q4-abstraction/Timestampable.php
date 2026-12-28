// Student Name: Afadu Francis Kwabena
//Student Id: 22482450.
//Question 4

<?php
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}