<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Http\Controllers;

use App\Enablement\Quotes\Data\Responses\ApplicationQuoteIndexData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\Nodifi\Enum\Values\AppLoanType;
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
            ->reject($this->shouldRemoveQuote(...))
            ->map(ApplicationQuoteIndexData::fromApplicationQuote(...))
            ->values();
    }

    private function shouldRemoveQuote(ApplicationQuote $quote): bool
    {
        return ($quote->application?->appLoanType() === AppLoanType::businessFunding()->value && $quote->isLenderComparison())
            || ($quote->application?->appLoanType() === AppLoanType::personalLoan()->value && $quote->isLenderComparison());
    }
}
