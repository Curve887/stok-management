<?php

namespace App\Exceptions;

use Exception;

class InsufficientStockException extends Exception
{
    public function __construct(
        public readonly int $available,
        public readonly int $requested,
    ) {
        parent::__construct("Stok tidak mencukupi. Tersedia: {$available}, diminta: {$requested}.");
    }
}
