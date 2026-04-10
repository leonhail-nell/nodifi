<?php

declare(strict_types=1);

namespace App\Crm\Data;

use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use Illuminate\Contracts\Support\Arrayable;

final readonly class IntroducerData implements Arrayable
{
    public function __construct(
        public ?IntroducerAgreementType $agreementType,
        public ?IntroducerCategory $category,
        public ?string $otherCategory,
        public ?string $primaryEmail,
        public ?string $secondaryEmail,
        public ?string $bankAccountName,
        public ?string $bankAccountBsb,
        public ?string $bankAccountNumber,
    ) {}

    public function toArray(): array
    {
        return [
            'introducer_agreement_type' => $this->agreementType,
            'introducer_category' => $this->category,
            'introducer_other_category' => $this->otherCategory,
            'introducer_primary_email' => $this->primaryEmail,
            'introducer_secondary_email' => $this->secondaryEmail,
            'introducer_bank_account_name' => $this->bankAccountName,
            'introducer_bank_account_bsb' => $this->bankAccountBsb,
            'introducer_bank_account_number' => $this->bankAccountNumber,
        ];
    }
}
