<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class ShareholderOrOfficerOfACompanyInDifficulties extends LixiDataTransferObject
{
    public ?YesNo $acknowledgement;

    public ?string $details;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'acknowledgement' => YesNo::tryFrom(data_get($parameters, 'acknowledgement')),
        ]));
    }
}
