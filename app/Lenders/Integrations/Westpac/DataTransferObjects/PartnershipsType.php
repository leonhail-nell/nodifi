<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;

final class PartnershipsType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\PartnershipType[]|null */
    public ?array $partnership;

    public static function fromApplication(Application $application): self
    {
        return new self([
            'partnership' => $application->businesses
                ->filter(fn (Business $business) => Kinds\Business::tryFrom(
                    $business->kind_id)?->equals(Kinds\Business::partnership()
                    ))
                ->map(fn (Business $business) => PartnershipType::fromBusiness($business))
                ->values()
                ->all(),
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray()));
    }
}
