<?php

namespace App\Enums;

enum TransactionType: int
{
    case INCOME = 1;
    case EXPENSE = 0;

    public function label(): string
    {
        return match ($this) {
            self::INCOME => 'Income',
            self::EXPENSE => 'Expense',
        };
    }
}
