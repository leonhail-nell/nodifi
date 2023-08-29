<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;

final class CompanyApplicantsType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\CompanyApplicantType[]|null */
    public ?array $companyApplicant;

    public static function fromApplication(Application $application): self
    {
        return new self([
            'companyApplicant' => $application->businesses
                ->filter(function (Business $business) {
                    return Kinds\Business::tryFrom($business->kind_id)?->equals(Kinds\Business::company());
                })
                ->map(fn (Business $business) => CompanyApplicantType::fromBusiness($business))
                ->values()
                ->all(),
        ]);
    }
}
