<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Controllers;

use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperListData;
use App\ApplicationForms\CreditPapers\Requests\GetCreditPapersRequest;
use App\Models\Application\Application;
use Spatie\LaravelData\PaginatedDataCollection;

class GetCreditPapersController
{
    public function __invoke(GetCreditPapersRequest $request, Application $application)
    {
        return CreditPaperListData::collect($application->creditPapers()->orderBy('created_at', 'desc')->paginate(
            perPage: $request->rowsPerPage(),
            page: $request->page()
        ), PaginatedDataCollection::class);
    }
}
