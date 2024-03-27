<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Controllers;

use App\ApplicationForms\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\CreditPaper;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response as OpenApiResponse;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response;

class DeleteCreditPaperController
{
    #[Operation('Delete Credit Paper')]
    #[Tag(ApiGroup::CreditPapers->value)]
    #[OpenApiResponse(status: Response::HTTP_NO_CONTENT)]
    public function __invoke(
        Application $application,
        CreditPaper $creditPaper,
    ) {
        $creditPaper->delete();

        return response()->noContent();
    }
}
