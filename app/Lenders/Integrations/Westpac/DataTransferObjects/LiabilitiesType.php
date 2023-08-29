<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Models\Application\Application;
use App\Models\Application\Liability;

final class LiabilitiesType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\LiabilityType[]|null */
    public ?array $liability;

    public static function fromApplication(Application $application): static
    {
        return new self([
            'liability' => $application->liabilities->map(
                fn (Liability $liability) => LiabilityType::fromLiability($liability),
            )->values()->all(),
        ]);
    }
}
