<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\Base;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\Company as CompanyApplicant;
use App\Models\Application\Business;
use Spatie\DataTransferObject\DataTransferObject;

final class Company extends DataTransferObject
{
    public CompanyApplicant $companyApplicant;

    public static function fromBusiness(Business $business): self
    {
        return new self([
            'companyApplicant' => CompanyApplicant::fromBusiness($business),
        ]);
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(parent::toArray(), 'snake');
    }
}
