// Student Name: Afadu Francis Kwabena
//Student Id: 22482450.
//Question 3

<?php
declare(strict_types=1);

require_once "PaymentMethod.php";

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}