<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Http\Controllers;

use App\Enablement\Quotes\Data\Responses\ApplicationQuoteData;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;

final readonly class GetApplicationQuoteController
{
    public function __invoke(
        Application $application,
        ApplicationQuote $applicationQuote,
    ) {
        return ApplicationQuoteData::fromApplicationQuote($applicationQuote);
    }
}
