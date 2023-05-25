<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class RapidDecisionSmallTicketType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $customerType;

    public ?Enum\YesNo $lessThan55k;

    public ?Enum\YesNo $validABN;

    public ?string $creditBureuRecordSatisfactory;

    public ?Enum\YesNo $CFALApplicationIn2Years;

    public ?Enum\YesNo $minusEquity;

    public ?Enum\YesNo $privacyConsentObtained;

    public ?Enum\YesNo $ownresidencialProperty;

    public ?string $exposureapproved;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
