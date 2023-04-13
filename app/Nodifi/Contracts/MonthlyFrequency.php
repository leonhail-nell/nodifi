<?php

namespace App\Nodifi\Contracts;

interface MonthlyFrequency
{
    public function monthlyDividend(): float;
}
