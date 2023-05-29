<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;

final class RapidDecisionSmallTicketType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $customerType;

    public ?YesNo $lessThan55k;

    public ?YesNo $validABN;

    public ?string $creditBureuRecordSatisfactory;

    public ?YesNo $CFALApplicationIn2Years;

    public ?YesNo $minusEquity;

    public ?YesNo $privacyConsentObtained;

    public ?YesNo $ownresidencialProperty;

    public ?string $exposureapproved;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
