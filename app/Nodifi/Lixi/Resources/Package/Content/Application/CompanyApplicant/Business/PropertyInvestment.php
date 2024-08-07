<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Business;

use App\Nodifi\Lixi\Enum\YesNoIntent;
use App\Nodifi\Lixi\LixiDataTransferObject;

class PropertyInvestment extends LixiDataTransferObject
{
    public ?string $details;

    public ?YesNoIntent $isInvolved;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'isInvolved' => YesNoIntent::tryFrom(data_get($parameters, 'isInvolved')),
        ]));
    }
}
