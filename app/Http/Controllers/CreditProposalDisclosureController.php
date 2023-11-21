<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ShowCreditProposalDisclosureRequest;
use App\Http\Requests\StoreCreditProposalDisclosureRequest;
use App\Http\Requests\UpdateCreditProposalDisclosureRequest;
use App\Http\Requests\ViewCreditProposalDisclosuresRequest;
use App\Http\Resources\CreditProposalDisclosureResource;
use App\Models\Application\Application;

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
        $disclosure = $application->creditProposalDisclosure ?: $application->creditProposalDisclosure()->make();
        $disclosure->fill($request->validated())->save();

        return CreditProposalDisclosureResource::make($disclosure);
    }

    public function update(UpdateCreditProposalDisclosureRequest $request, Application $application)
    {
        $application->creditProposalDisclosure->update($request->validated());

        return CreditProposalDisclosureResource::make($application->creditProposalDisclosure);
    }
}
