<?php

declare(strict_types=1);

namespace App\Calculators\Events;

use App\Models\Application\Calculator;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FinancialScorecardWasAggregated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Calculator $calculator)
    {
        //
    }
}
