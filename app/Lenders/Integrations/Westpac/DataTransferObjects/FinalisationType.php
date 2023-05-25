<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class FinalisationType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $risks;

    public ?string $mitigants;

    public ?string $securityCommentary;

    public ?string $recommendation;

    public ?string $purposeExecutiveSummary;

    public ?string $background;

    public ?Enum\YesNo $documentProduction;

    public ?Enum\YesNo $areStatutoryPaymentsUpdated;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
