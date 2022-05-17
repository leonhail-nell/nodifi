<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Enum\VisitContactType;
use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class VisitContact extends FlexibleDataTransferObject
{
    public ?string $x_ContactParty;

    public ?VisitContactType $type;

    public ?YesNo $boatAccessOnly;

    public ?YesNo $fourWDAccessOnly;

    public ?string $details;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'boatAccessOnly' => YesNo::tryFrom(data_get($parameters, 'boatAccessOnly')),
            'fourWDAccessOnly' => YesNo::tryFrom(data_get($parameters, 'fourWDAccessOnly')),
            'type' => VisitContactType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
