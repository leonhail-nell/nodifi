<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Http\Controllers;

use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\OpenApi\Attributes;
use Illuminate\Http\Response;

final readonly class DeleteApplicationQuoteController
{
    #[Attributes\Operation('Delete Application Quote')]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(status: Response::HTTP_NO_CONTENT)]
    public function __invoke(
        Application $application,
        ApplicationQuote $applicationQuote,
    ) {
        $applicationQuote->lenderComparison?->quote()->delete();
        $applicationQuote->lenderComparison()->delete();

        $applicationQuote->loanCalculator()->delete();

        $applicationQuote->delete();

        return response()->noContent();
    }
}
