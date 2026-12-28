// Student Name: Afadu Francis Kwabena
//Student Id: 22482450.
//Question 2

<?php
declare(strict_types=1);

require_once "FoodItem.php";
require_once "SmartPhone.php";

function ask(string $question): string
{
    echo $question . ": ";
    return trim((string) fgets(STDIN));
}

function askNumber(string $question): float
{
    $value = ask($question);
    while (!is_numeric($value) || (float) $value < 0) {
        $value = ask("Please enter a number, 0 or more");
    }
    return (float) $value;
}

$foods = [];
while (count($foods) < 2) {
    echo "--- Food item " . (count($foods) + 1) . " ---" . PHP_EOL;
    try {
        $foods[] = new FoodItem(
            ask("Name"),
            askNumber("Price"),
            ask("SKU"),
            ask("Expiry date (YYYY-MM-DD)")
        );
    } catch (InvalidArgumentException $e) {
        echo $e->getMessage() . PHP_EOL;
    }
}

echo "--- Electronic item ---" . PHP_EOL;
$electronic = new ElectronicItem(
    ask("Name"),
    askNumber("Price"),
    ask("SKU"),
    (int) askNumber("Warranty (months)")
);

echo "--- Smartphone ---" . PHP_EOL;
$phone = new SmartPhone(
    ask("Name"),
    askNumber("Price"),
    ask("SKU"),
    (int) askNumber("Warranty (months)"),
    (int) askNumber("Storage (GB)")
);

echo PHP_EOL . "=== Summaries ===" . PHP_EOL;
foreach ([$foods[0], $foods[1], $electronic, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = date("Y-m-d");
foreach ($foods as $food) {
    echo $food->getSku() . " expired? " . ($food->isExpired($today) ? "Yes" : "No") . PHP_EOL;
}

$percent = askNumber("Discount percent for the phone");
while ($percent > 100) {
    $percent = askNumber("Enter 100 or less");
}
$phone->applyDiscount($percent);
echo $phone->getSummary() . PHP_EOL;

echo "Is a Product? " . ($phone instanceof Product ? "Yes" : "No") . PHP_EOL;
echo "Parent: " . get_parent_class($phone) . PHP_EOL;
echo "Grandparent: " . get_parent_class(get_parent_class($phone)) . PHP_EOL;