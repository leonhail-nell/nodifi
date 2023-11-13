<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects;

use App\Models\Application\CreditProposalDisclosure;

readonly class CPDD
{
    public function __construct(
        public string $clientLenderPreference,
        public string $whyThisLender,
        public string $lookingFor,
        public string $priorities,
        public string $needsObjectives,
        public string $clientBudgetedMonthlyRepayment,
        public string $clientAdditionalPayments,
        public string $clientSettlement,
        public string $recommendationReasoning,
        public string $otherPriorities,
    ) {
    }

    public static function fromCreditProposalDisclosure(CreditProposalDisclosure $cpdd): self
    {
        return new static(
            clientLenderPreference: $cpdd->client_lender_preference ?: '',
            whyThisLender: $cpdd->why_this_lender ?: '',
            lookingFor: $cpdd->looking_for ?: '',
            priorities: $cpdd->formatPriorities() ?: '',
            needsObjectives: $cpdd->needs_objectives ?: '',
            clientBudgetedMonthlyRepayment: $cpdd->client_budgeted_monthly_repayment ?: '',
            clientAdditionalPayments: $cpdd->client_additional_payments ?: '',
            clientSettlement: $cpdd->client_settlement ?: '',
            otherPriorities: $cpdd->other_priorities ?? '',
            recommendationReasoning: $cpdd->tmd_client_recommendation_reason ?? '',

        );
    }
}
