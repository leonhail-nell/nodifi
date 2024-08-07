<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\RepaymentOptions;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class SaleOfAssetsDetails extends LixiDataTransferObject
{
    public ?YesNo $lenderHeldSecurity;

    public ?string $lenderHeldSecurityDescription;

    public ?YesNo $otherAssets;

    public ?string $otherAssetsDescription;

    public ?YesNo $otherLenderHeldProperty;

    public ?string $otherLenderHeldPropertyDescription;

    public ?YesNo $otherLenderHeldSecurity;

    public ?string $otherLenderHeldSecurityDescription;

    public ?YesNo $shares;

    public ?string $sharesDescription;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'lenderHeldSecurity' => YesNo::tryFrom(data_get($parameters, 'lenderHeldSecurity')),
            'otherAssets' => YesNo::tryFrom(data_get($parameters, 'otherAssets')),
            'otherLenderHeldProperty' => YesNo::tryFrom(data_get($parameters, 'otherLenderHeldProperty')),
            'otherLenderHeldSecurity' => YesNo::tryFrom(data_get($parameters, 'otherLenderHeldSecurity')),
            'shares' => YesNo::tryFrom(data_get($parameters, 'shares')),
        ]));
    }
}
