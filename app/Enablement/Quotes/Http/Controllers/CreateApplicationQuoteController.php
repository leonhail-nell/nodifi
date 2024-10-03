<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Http\Controllers;

use App\Enablement\Quotes\Actions\CreateApplicationQuote;
use App\Enablement\Quotes\Data\Responses\ApplicationQuoteData;
use App\Enablement\Quotes\Enums\ApplicationQuoteType;
use App\Enablement\Quotes\Http\Requests\CreateApplicationQuoteRequest;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes;

class CreateApplicationQuoteController
{
    #[Attributes\Operation('Create Application Quote')]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Request(CreateApplicationQuoteRequest::class)]
    #[Attributes\Response(ApplicationQuoteData::class)]
    public function __invoke(
        CreateApplicationQuoteRequest $request,
        Application $application,
        CreateApplicationQuote $createApplicationQuote,
    ) {
        return ApplicationQuoteData::fromApplicationQuote($createApplicationQuote(
            application: $application,
            type: $request->enum('type', ApplicationQuoteType::class) ?? ApplicationQuoteType::LenderComparison,
        ));
    }
}
