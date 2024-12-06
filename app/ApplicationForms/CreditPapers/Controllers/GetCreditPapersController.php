<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Controllers;

use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperListData;
use App\ApplicationForms\CreditPapers\Requests\GetCreditPapersRequest;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetCreditPapersController
{
    #[Operation('Get Credit Papers')]
    #[Tag(ApiGroup::ApplicationFormsCreditPapers->value)]
    #[Request(GetCreditPapersRequest::class)]
    #[Response(CreditPaperListData::class, isCollection: true, isPaginated: true)]
    public function __invoke(GetCreditPapersRequest $request, Application $application)
    {
        return CreditPaperListData::collection($application->creditPapers()->orderBy('created_at', 'desc')->paginate(
            perPage: $request->rowsPerPage(),
            page: $request->page()
        ));
    }
}
