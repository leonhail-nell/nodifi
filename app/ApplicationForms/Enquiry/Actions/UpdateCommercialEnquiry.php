<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Actions;

use App\ApplicationForms\Data\Models\UpdateCommercialEnquiryData;
use App\ApplicationForms\Enquiry\Data\Responses\CommercialLenderData;
use App\ApplicationForms\Enquiry\Requests\UpdateEnquiryRequest;
use App\Models\Application\Application;
use App\Models\Application\CommercialEnquiry;

class UpdateCommercialEnquiry
{
    public function __invoke(
        UpdateEnquiryRequest $request,
        Application $application,
    ): Application {
        $enquiry = $application->commercialEnquiry ?: $application->commercialEnquiry()->create();

        $enquiry->update(
            UpdateCommercialEnquiryData::from($request)->toArray()
        );

        if ($request->has('lendersBanking.otherLenders')) {
            $this->handleOtherLenders(
                $enquiry,
                $request
            );
        }

        return $application->refresh();
    }

    private function handleOtherLenders(
        CommercialEnquiry $commercialEnquiry,
        UpdateEnquiryRequest $request,
    ): void {
        [$other, $alternative] = $request->collect('lendersBanking.otherLenders')
            ->partition(fn ($value) => CommercialLenderData::from($value)?->value === UpdateEnquiryRequest::OTHER_LENDER_VALUE);

        $commercialEnquiry->alternativeLenders()->sync($alternative?->pluck('value') ?? []);

        $commercialEnquiry->update([
            'other_lenders' => $other?->pluck('label') ?? [],
        ]);
    }
}
