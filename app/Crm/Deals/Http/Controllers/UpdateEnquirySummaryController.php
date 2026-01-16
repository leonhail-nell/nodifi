<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Deals\Actions\UpdateEnquirySummary;
use App\Crm\Deals\Data\Responses\EnquirySummaryData;
use App\Crm\Deals\Http\Requests\UpdateEnquirySummaryRequest;
use App\Enums\Leads;
use App\Enums\ProductType;
use App\Models\Application\Application;

final readonly class UpdateEnquirySummaryController
{
    public function __invoke(
        UpdateEnquirySummaryRequest $request,
        Application $application,
        UpdateEnquirySummary $updateEnquirySummary,
    ) {
        return EnquirySummaryData::fromApplication(
            $updateEnquirySummary(
                application: $application,
                leadPurpose: $request->enum('leadPurpose', Leads\Purpose::class),
                enquiryAmount: $request->filled('enquiryAmount') ? (float) $request->input('enquiryAmount') : null,
                loanType: $request->enum('loanType', ProductType::class),
                bestTimeToContact: $request->enum('bestTimeToContact', Leads\BestTimeToContact::class),
                numberOfAttempts: $request->integer('numberOfAttempts'),
            )
        );
    }
}
