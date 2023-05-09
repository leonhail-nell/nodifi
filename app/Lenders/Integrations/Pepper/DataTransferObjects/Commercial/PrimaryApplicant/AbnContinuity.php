<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\PrimaryApplicant;

use App\Lenders\Integrations\Pepper\Enum\IndustryType;
use App\Models\Application\Business;
use Spatie\DataTransferObject\DataTransferObject;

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
            'mainBusinessActivity' => $business->lender->pepper->mainBusinessActivity,
        ]);
    }
}
