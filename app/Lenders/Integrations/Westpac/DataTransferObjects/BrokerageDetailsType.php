<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class BrokerageDetailsType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $brokerageName;

    public ?Enum\BrokerageDetails\FirmType $firmType;

    public ?string $ABNACN;

    public ?string $tradingName;

    public ?Enum\YesNo $privacyClause;

    public ?Enum\YesNo $CRBClause;

    public ?Enum\YesNo $saEnumClause;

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
