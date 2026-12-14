<?php

function calculateTotal(float $price, int $quantity): float
{
    return $price * $quantity;
}

$total = calculateTotal(100, 3);

echo "Welcome to PHP CI/CD!";
echo "\nTotal: " . $total . " MAD";