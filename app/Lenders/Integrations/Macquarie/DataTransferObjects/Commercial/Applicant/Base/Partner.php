<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\Base;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\Partner as PartnerApplicant;
use App\Models\Application\Business;
use Spatie\DataTransferObject\DataTransferObject;

final class Partner extends DataTransferObject
{
    public PartnerApplicant $partnershipApplicant;

    public static function fromBusiness(Business $business): self
    {
        return new self([
            'partnershipApplicant' => PartnerApplicant::fromBusiness($business),
        ]);
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(parent::toArray(), 'snake');
    }
}
