<?php

declare(strict_types=1);

use App\Models\Application\FinancialAnalysis;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Arr;

return new class() extends Migration
{
    public function up(): void
    {
        FinancialAnalysis::whereNotNull('earnings_multiple')->each(function (FinancialAnalysis $financialAnalysis) {
            $financialAnalysis->update([
                'earnings_multiple' => Arr::snakeCaseKey($financialAnalysis->earnings_multiple->toArray()),
            ]);
        });
    }
};
