<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Overview;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class BranchStamp extends LixiDataTransferObject
{
    public ?YesNo $stamped;

    public ?YesNo $stampRequired;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'stampRequired' => YesNo::tryFrom(data_get($parameters, 'stampRequired')),
            'stamped' => YesNo::tryFrom(data_get($parameters, 'stamped')),
        ]));
    }
}
