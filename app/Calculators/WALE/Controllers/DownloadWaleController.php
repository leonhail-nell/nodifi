<?php

declare(strict_types=1);

namespace App\Calculators\WALE\Controllers;

use App\Calculators\WALE\Data\Input;
use App\Calculators\WALE\Requests\WaleCalculatorRequest;
use App\Documents\Documents;
use App\Documents\WeightedAverageLeaseExpiry;

class DownloadWaleController
{
    public function __invoke(
        WaleCalculatorRequest $request,
        Documents $documents,
    ) {
        return $documents
            ->generatePdf(new WeightedAverageLeaseExpiry(
                input: Input::fromWaleCalculatorRequest($request),
                logoPath: $request->user()?->defaultGroup?->logoPath(),
            ))
            ->download();
    }
}
