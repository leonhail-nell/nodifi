<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Controllers;

use App\ApplicationForms\CreditPapers\Actions\CompleteCreditPaper;
use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperData;
use App\ApplicationForms\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\CreditPaper;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class CompleteCreditPaperController
{
    #[Operation('Complete Credit Paper')]
    #[Tag(ApiGroup::CreditPapers->value)]
    #[Response(CreditPaperData::class)]
    public function __invoke(
        Application $application,
        CreditPaper $creditPaper,
        CompleteCreditPaper $completeCreditPaper,
    ) {
        return CreditPaperData::from($completeCreditPaper($application, $creditPaper));
    }
}
