<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Calculators\Enum\FinancialAnalysis\CashFlowChart;
use App\Calculators\Enum\FinancialAnalysis\FundingAndServicingChart;
use App\Calculators\Enum\FinancialAnalysis\ProfitabilityChart;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\AsEnumCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancialAnalysis extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected $guarded = [];

    protected $casts = [
        'id' => 'string',
        'profitability_charts' => AsEnumCollection::class.':'.ProfitabilityChart::class,
        'cash_flow_charts' => AsEnumCollection::class.':'.CashFlowChart::class,
        'funding_and_servicing_charts' => AsEnumCollection::class.':'.FundingAndServicingChart::class,
    ];

    public function calculator(): BelongsTo
    {
        return $this->belongsTo(Calculator::class);
    }
}
