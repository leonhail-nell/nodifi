<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Business;

use App\Nodifi\Lixi\Enum\YesNoIntent;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PropertyInvestment extends FlexibleDataTransferObject
{
    public ?string $details;

    public ?YesNoIntent $isInvolved;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'isInvolved' => YesNoIntent::tryFrom(data_get($parameters, 'isInvolved')),
        ]));
    }
}
