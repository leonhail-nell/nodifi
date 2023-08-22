<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects;

use App\Models\Application\CreditProposalDisclosure;

readonly class Referrer
{
    public function __construct(
        public string $name,
        public int $comissionPlanFee,
    ) {
    }

    public static function fromCreditProposalDisclosure(CreditProposalDisclosure $disclosure): self
    {
        return new static(
            $disclosure->referral_partner_name ?: '',
            $disclosure->referral_fee_estimate ?: 0
        );
    }
}
