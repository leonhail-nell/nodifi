<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Calculators;

use App\Calculators\WALE\Data\Input;
use App\Calculators\WALE\Requests\WaleCalculatorRequest;
use App\Documents\Documents;
use App\Documents\WeightedAverageLeaseExpiry;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class DownloadWaleController
{
    #[Operation('Download Weighted Average Lease Expiry Calculator')]
    #[Tag('Calculators')]
    #[Request(WaleCalculatorRequest::class)]
    #[Response(
        description: 'A download response containing the PDF.',
        type: 'application/pdf'
    )]
    public function __invoke(
        WaleCalculatorRequest $request,
        Documents $documents,
    ) {
        return $documents
            ->generatePdf(new WeightedAverageLeaseExpiry(
                name: $request->name ?: '',
                input: Input::fromWaleCalculatorRequest($request),
                logoPath: $request->user()?->defaultGroup?->logoPath(),
            ))
            ->download();
    }
}
