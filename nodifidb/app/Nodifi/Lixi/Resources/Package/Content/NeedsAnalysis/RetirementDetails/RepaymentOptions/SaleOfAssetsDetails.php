<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\RepaymentOptions;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SaleOfAssetsDetails extends FlexibleDataTransferObject
{
    public ?YesNo $lenderHeldSecurity;

    public ?YesNo $otherAssets;

    public ?YesNo $otherLenderHeldProperty;

    public ?YesNo $otherLenderHeldSecurity;

    public ?YesNo $shares;

    public ?string $lenderHeldSecurityDescription;

    public ?string $otherAssetsDescription;

    public ?string $otherLenderHeldPropertyDescription;

    public ?string $otherLenderHeldSecurityDescription;

    public ?string $sharesDescription;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'lenderHeldSecurity' => YesNo::tryFrom(data_get($parameters, 'lenderHeldSecurity')),
            'otherAssets' => YesNo::tryFrom(data_get($parameters, 'otherAssets')),
            'otherLenderHeldProperty' => YesNo::tryFrom(data_get($parameters, 'otherLenderHeldProperty')),
            'otherLenderHeldSecurity' => YesNo::tryFrom(data_get($parameters, 'otherLenderHeldSecurity')),
            'shares' => YesNo::tryFrom(data_get($parameters, 'shares')),
        ]));
    }
}
