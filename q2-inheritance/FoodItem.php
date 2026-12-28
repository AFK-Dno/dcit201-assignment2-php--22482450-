// Student Name: Afadu Francis Kwabena
//Student Id: 22482450.
//Question 2

<?php
declare(strict_types=1);

require_once "Product.php";

class FoodItem extends Product
{
    public function __construct(string $name, float $price, string $sku, private string $expiryDate)
    {
        parent::__construct($name, $price, $sku);

        $date = DateTime::createFromFormat("Y-m-d", $expiryDate);
        if ($date === false || $date->format("Y-m-d") !== $expiryDate) {
            throw new InvalidArgumentException("Expiry date must be a real date (YYYY-MM-DD)");
        }
    }

    public function isExpired(string $today): bool
    {
        // Y-m-d dates can be compared as text
        return $today > $this->expiryDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Expires: " . $this->expiryDate;
    }
}