<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Http\Controllers;

use App\Enablement\Quotes\Data\Responses\ApplicationQuoteData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\OpenApi\Attributes;

final readonly class GetApplicationQuoteController
{
    #[Attributes\Operation('Get Application Quote')]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(ApplicationQuoteData::class)]
    public function __invoke(
        Application $application,
        ApplicationQuote $applicationQuote,
    ) {
        return ApplicationQuoteData::fromApplicationQuote($applicationQuote);
    }
}
