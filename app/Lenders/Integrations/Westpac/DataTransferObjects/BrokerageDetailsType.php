<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;

final class BrokerageDetailsType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $brokerageName;

    public ?Enum\BrokerageDetails\FirmType $firmType;

    public ?string $ABNACN;

    public ?string $tradingName;

    public ?YesNo $privacyClause;

    public ?YesNo $CRBClause;

    public ?YesNo $saEnumClause;

    public ?string $OSInformation;

    public ?string $otherSysCode;

    public ?PrivacyOfficerType $privacyOfficer;

    public ?CRBType $CRB;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
