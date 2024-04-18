<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Controllers;

use App\ApplicationForms\CreditPapers\Actions\CreateEmptyCreditPaper;
use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperData;
use App\ApplicationForms\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response as OpenApiResponse;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CreateCreditPaperController
{
    #[Operation('Create Credit Paper')]
    #[Tag(ApiGroup::CreditPapers->value)]
    #[OpenApiResponse(CreditPaperData::class, Response::HTTP_CREATED)]
    public function __invoke(
        Request $request,
        Application $application,
        CreateEmptyCreditPaper $createCreditPaper,
    ) {
        return CreditPaperData::from($createCreditPaper(
            application: $application,
            user: $request->user()
        ));
    }
}
