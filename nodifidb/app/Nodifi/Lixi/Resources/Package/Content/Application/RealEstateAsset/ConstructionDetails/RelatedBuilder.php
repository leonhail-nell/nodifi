<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\ConstructionDetails;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RelatedBuilder extends FlexibleDataTransferObject
{
    public ?YesNo $acknowledgement;

    public ?string $details;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'acknowledgement' => YesNo::tryFrom(data_get($parameters, 'acknowledgement')),
        ]));
    }
}
