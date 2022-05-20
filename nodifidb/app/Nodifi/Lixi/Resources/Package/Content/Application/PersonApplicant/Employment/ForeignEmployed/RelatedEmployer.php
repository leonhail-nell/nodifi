<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\ForeignEmployed;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Enum\YesNo;

class RelatedEmployer extends LixiDataTransferObject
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
