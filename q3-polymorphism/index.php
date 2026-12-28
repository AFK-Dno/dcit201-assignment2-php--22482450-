// Student Name: Afadu Francis Kwabena
//Student Id: 22482450.
//Question 3

<?php
declare(strict_types=1);

require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";
require_once "checkout.php";

function ask(string $question): string
{
    echo $question . ": ";
    return trim((string) fgets(STDIN));
}

try {
    new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo "Invalid number caught: " . $e->getMessage() . PHP_EOL;
}

$momo = null;
while ($momo === null) {
    $network = Network::tryFrom(ask("Network (MTN, Telecel, AirtelTigo)"));
    if ($network === null) {
        echo "Unknown network" . PHP_EOL;
        continue;
    }
    try {
        $momo = new MobileMoney($network, ask("Phone number"));
    } catch (InvalidArgumentException $e) {
        echo $e->getMessage() . PHP_EOL;
    }
}

$payments = [
    $momo,
    new CardPayment(ask("Card number (use a made-up one)")),
    new CashPayment(),
    new BankTransfer(ask("Bank name")),
];

$totalFees = 0.0;
foreach ($payments as $payment) {
    echo checkout($payment, 200) . PHP_EOL;
    $totalFees += $payment->getFee(200);
}
echo "Total fees: GHS " . number_format($totalFees, 2) . PHP_EOL;