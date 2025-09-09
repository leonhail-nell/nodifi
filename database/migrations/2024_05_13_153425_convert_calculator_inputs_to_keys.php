<?php

declare(strict_types=1);

use App\Calculators\Enums\CalculatorType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class() extends Migration
{
    public function up(): void
    {
        DB::table('calculators')
            ->where('type', CalculatorType::WeightedAverageLeaseExpiry->value)
            ->update(['input->type' => CalculatorType::WeightedAverageLeaseExpiry->value]);

        DB::table('calculators')
            ->where('type', CalculatorType::FinancialScorecard->value)
            ->update(['input->type' => CalculatorType::FinancialScorecard->value]);

        DB::table('calculators')
            ->where('type', CalculatorType::StatementOfPosition->value)
            ->update(['input->type' => CalculatorType::StatementOfPosition->value]);

        DB::table('calculators')
            ->where('type', CalculatorType::BusinessActivityStatement->value)
            ->update(['input->type' => CalculatorType::BusinessActivityStatement->value]);

        DB::table('calculators')
            ->where('type', CalculatorType::PropertyDevelopmentFundingWorksheet->value)
            ->update(['input->type' => CalculatorType::PropertyDevelopmentFundingWorksheet->value]);
    }
};
