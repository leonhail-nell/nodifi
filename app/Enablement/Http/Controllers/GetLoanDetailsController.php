<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Data\Responses\LoanDetailsData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes;
use Illuminate\Http\Request;

class GetLoanDetailsController
{
    #[Attributes\Operation(
        name: 'Get Loan Details',
        description: 'Retrieve data to display specific loan details.'
    )]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(LoanDetailsData::class)]
    public function __invoke(
        Request $request,
        Application $application,
    ): LoanDetailsData {
        return LoanDetailsData::fromLoan(
            $application->loan
        );
    }
}
