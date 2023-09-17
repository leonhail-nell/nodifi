<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Models\Application as Models;

final class TrustApplicantsType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\TrustApplicantType[]|null */
    public ?array $trustApplicant;

    public static function fromApplication(Models\Application $application): self
    {
        return new self([
            'trustApplicant' => $application->businesses
                ->filter->isTrust()
                ->map(fn (Models\Business $business) => TrustApplicantType::fromBusiness($business))
                ->values()
                ->all(),
        ]);
    }

    public function toArray(): array
    {
        return array_filter(parent::toArray());
    }
}
