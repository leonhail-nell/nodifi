<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;

final class FinalisationType extends DataTransferObject
{
    public ?string $risks;

    public ?string $mitigants;

    public ?string $securityCommentary;

    public ?string $recommendation;

    public ?string $purposeExecutiveSummary;

    public ?string $background;

    public ?YesNo $documentProduction;

    public ?YesNo $areStatutoryPaymentsUpdated;
}
