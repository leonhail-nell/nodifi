<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Enum\VisitContactType;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class VisitContact extends LixiDataTransferObject
{
    public ?YesNo $boatAccessOnly;

    public ?string $details;

    public ?YesNo $fourWDAccessOnly;

    public ?VisitContactType $type;

    public ?string $x_ContactParty;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'boatAccessOnly' => YesNo::tryFrom(data_get($parameters, 'boatAccessOnly')),
            'fourWDAccessOnly' => YesNo::tryFrom(data_get($parameters, 'fourWDAccessOnly')),
            'type' => VisitContactType::tryFrom(data_get($parameters, 'type')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_ContactParty',
        ];
    }
}
