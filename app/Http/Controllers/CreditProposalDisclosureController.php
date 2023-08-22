<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Documents\DataTransferObjects\Loan;
use App\Documents\Jobs\CreateCreditProposalDisclosure;
use App\Http\Requests\ShowCreditProposalDisclosureRequest;
use App\Http\Requests\StoreCreditProposalDisclosureRequest;
use App\Http\Requests\ViewCreditProposalDisclosuresRequest;
use App\Http\Resources\CreditProposalDisclosureResource;
use App\Models\Application\Application;
use App\Models\Application\CreditProposalDisclosure;
use Illuminate\Support\Arr;

class CreditProposalDisclosureController
{
    public function index(ViewCreditProposalDisclosuresRequest $request, Application $application)
    {
        return CreditProposalDisclosureResource::collection(
            $application->creditProposalDisclosures()->with('lender')->latest()->get()
        );
    }

    public function show(ShowCreditProposalDisclosureRequest $request, Application $application)
    {
        return CreditProposalDisclosureResource::make(
            $application->creditProposalDisclosure
        );
    }

    public function store(StoreCreditProposalDisclosureRequest $request, Application $application)
    {
        if ($application->creditProposalDisclosure?->willBeVoid(
            $application->loan->actualLender,
            Loan::fromLoan($application->loan),
            $request->only(CreditProposalDisclosure::VOIDABLE_FIELDS)
        )) {
            $application->creditProposalDisclosure->void();
            $application->load('creditProposalDisclosure');
        }

        $disclosure = $application->creditProposalDisclosure ?: $application->creditProposalDisclosures()->create([
            'lender_id' => $request->validated('lender_id', $application->loan->actual_lender_id),
            'fingerprint' => Loan::fromLoan($application->loan)->fingerprint(),
            ...Arr::except($request->validated(), [
                'lender_id',
            ]),
        ]);

        CreateCreditProposalDisclosure::dispatchIf(
            $disclosure->wasRecentlyCreated,
            $application->setRelation('creditProposalDisclosure', $disclosure)
        );

        return CreditProposalDisclosureResource::make($disclosure);
    }
}
