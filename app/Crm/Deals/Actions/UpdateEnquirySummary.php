<?php

declare(strict_types=1);

namespace App\Crm\Deals\Actions;

use App\Enums\Leads\BestTimeToContact;
use App\Enums\Leads\Purpose;
use App\Enums\ProductType;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\LoanType;

final readonly class UpdateEnquirySummary
{
    public function __invoke(
        Application $application,
        ?Purpose $leadPurpose,
        ?float $enquiryAmount,
        ?ProductType $loanType,
        ?BestTimeToContact $bestTimeToContact,
        int $numberOfAttempts,
    ): Application {
        $lead = $application->leads()->firstOrCreate();

        $lead->update([
            'purpose' => $leadPurpose,
            'purchase_1_purchase_price' => $enquiryAmount,
            'best_time_to_contact' => $bestTimeToContact,
            'contact_attempts' => $numberOfAttempts,
            'loan_type' => $loanType === ProductType::Secured
                ? LoanType::assetFinance()
                : ($loanType === ProductType::Unsecured ? LoanType::unsecured() : null),
        ]);

        return $application->refresh();
    }
}
