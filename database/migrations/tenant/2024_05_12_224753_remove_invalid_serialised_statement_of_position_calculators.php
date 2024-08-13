<?php

declare(strict_types=1);

use App\Calculators\Enums\CalculatorType;
use App\Models\Application\Calculator;
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration
{
    public function up(): void
    {
        Calculator::where('type', CalculatorType::StatementOfPosition)
            ->each(function (Calculator $calculator) {
                $calculator->people()->detach();
                $calculator->businesses()->detach();

                $calculator->delete();
            });
    }
};
