<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Documents\DataTransferObjects\Loan;
use App\Documents\Jobs\CreateCreditProposalDisclosure;
use App\Http\Requests\GenerateCreditProposalDisclosureRequest;
use App\Http\Resources\CreditProposalDisclosureResource;
use App\Models\Application\Application;
use Illuminate\Support\Arr;

class GenerateCreditProposalDisclosure
{
    public function __invoke(GenerateCreditProposalDisclosureRequest $request, Application $application)
    {
        $disclosure = tap($application->creditProposalDisclosure()->current()->latest()->firstOrFail())->update([
            'lender_id' => $request->validated('lender_id', $application->loan->actual_lender_id),
            'fingerprint' => Loan::fromLoan($application->loan)->fingerprint(),
            ...Arr::except($request->validated(), [
                'lender_id',
            ]),
        ]);

        CreateCreditProposalDisclosure::dispatch(
            $application->setRelation('creditProposalDisclosure', $disclosure)
        );

        return CreditProposalDisclosureResource::make($disclosure);
    }
}
