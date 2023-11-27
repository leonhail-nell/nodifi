<?php

declare(strict_types=1);

namespace App\Calculators\Responses;

use App\Calculators\Data\YTDWage;
use App\Calculators\Data\YTDWageCalculatorOutput;
use App\Calculators\YTDWageCalculator;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class YTDWageCalculatorResponse implements Responsable
{
    public YTDWageCalculator $output;

    public function __construct(
        protected Request $request,
    ) {
        $this->output = new YTDWageCalculator(YTDWage::fromRequest($this->request));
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
