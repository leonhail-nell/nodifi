<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\ForeignEmployed;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RelatedEmployer extends FlexibleDataTransferObject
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
