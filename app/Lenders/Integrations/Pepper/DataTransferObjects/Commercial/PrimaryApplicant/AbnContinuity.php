<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\PrimaryApplicant;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\Commercial\IndustryType;
use App\Models\Application\Business;
use App\Models\Application\Income;

class AbnContinuity extends DataTransferObject
{
    public ?string $abn;

    public ?string $acn;

    public ?IndustryType $industry;

    public ?string $mainBusinessActivity;

    public static function fromBusiness(Business $business): static
    {
        return new static([
            'abn' => $business->abn_number,
            'acn' => $business->acn_number,
            'industry' => $business->lender->pepper->industry,
            'mainBusinessActivity' => $business->nature_of_business,
        ]);
    }

    public static function fromIncome(Income $income): static
    {
        return new static([
            'abn' => $income->abn,
            'industry' => $income->lender->pepper->industry,
            'mainBusinessActivity' => $income->nature_of_business,
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray());
    }
}
