<?php

declare(strict_types=1);

namespace App\Calculators\YearToDateWages\Responses;

use App\Calculators\YearToDateWages\Data\YTDWage;
use App\Calculators\YearToDateWages\Data\YTDWageCalculatorOutput;
use App\Calculators\YearToDateWages\YearToDateWage;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class YTDWageCalculatorResponse implements Responsable
{
    public YearToDateWage $output;

    public function __construct(
        protected Request $request,
    ) {
        $this->output = new YearToDateWage(YTDWage::fromRequest($this->request));
    }

    public function toResponse($request): JsonResponse
    {
        return response()->json([
            'data' => YTDWageCalculatorOutput::from([
                'amountPerCycle' => $this->output->amountPerCycle(),
                'annualisedAmount' => $this->output->annualisedAmount(),
                'ytdMonthly' => $this->output->ytdMonthly(),
            ])->toArray(),
        ]);
    }
}
