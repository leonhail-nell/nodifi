<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\Base;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\IndividualTrustee as IndividualTrusteeApplicant;
use App\Models\Application\Business;
use Spatie\DataTransferObject\DataTransferObject;

final class IndividualTrustee extends DataTransferObject
{
    public IndividualTrusteeApplicant $trustApplicant;

    public static function fromBusiness(Business $business): self
    {
        return new self([
            'trustApplicant' => IndividualTrusteeApplicant::fromBusiness($business),
        ]);
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(parent::toArray(), 'snake');
    }
}
