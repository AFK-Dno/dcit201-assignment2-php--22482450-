// Student Name: Afadu Francis Kwabena
//Student Id: 22482450.
//Question 3

<?php
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}