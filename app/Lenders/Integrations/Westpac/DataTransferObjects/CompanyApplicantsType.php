<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Models\Application\Application;
use App\Models\Application\Business;

final class CompanyApplicantsType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\CompanyApplicantType[]|null */
    public ?array $companyApplicant;

    public static function fromApplication(Application $application): self
    {
        return new self([
            'companyApplicant' => $application->businesses
                ->filter->isCompany()
                ->map(fn (Business $business) => CompanyApplicantType::fromBusiness($business))
                ->values()
                ->all(),
        ]);
    }

    public function toArray(): array
    {
        return array_filter(parent::toArray());
    }
}
