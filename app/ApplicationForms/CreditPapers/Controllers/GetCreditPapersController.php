<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Controllers;

use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperData;
use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperListData;
use App\ApplicationForms\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetCreditPapersController
{
    #[Operation('Get Credit Papers')]
    #[Tag(ApiGroup::CreditPapers->value)]
    #[Response(CreditPaperData::class)]
    public function __invoke(Application $application)
    {
        return CreditPaperListData::collection($application->creditPapers);
    }
}
