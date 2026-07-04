<?php

namespace App\Exceptions;

use Exception;

class InsufficientStockException extends Exception
{
    public function __construct(
    private string $productName,
    private float $requested,
    private float $available
) {
    parent::__construct(
        "Cannot transfer {$requested} units of '{$productName}'. Only {$available} available."
    );
}
}
