<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Http\Controllers;

use App\Enablement\Quotes\Data\Responses\ApplicationQuoteIndexData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Nodifi\Enum\ApplicantType;
use App\OpenApi\Attributes;

final readonly class GetApplicationQuotesController
{
    #[Attributes\Operation('Get Application Quotes')]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(ApplicationQuoteIndexData::class, isCollection: true)]
    public function __invoke(
        Application $application,
    ) {
        return $application
            ->applicationQuotes
            ->sortByDesc->created_at
            ->reject(
                fn ($quote) => $quote->application?->applicant_type?->value === ApplicantType::business()->value && $quote->isLenderComparison()
            )
            ->map(ApplicationQuoteIndexData::fromApplicationQuote(...))
            ->values();
    }
}
