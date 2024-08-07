<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class ResponsibleLending extends LixiDataTransferObject
{
    public ?YesNo $anticipatedChanges;

    /** @var \App\Nodifi\Lixi\Resources\Types\ResponsibleLending\Mitigant[]|null */
    public ?array $mitigant;

    /** @var \App\Nodifi\Lixi\Resources\Types\ResponsibleLending\SignificantChange[]|null */
    public ?array $significantChange;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'anticipatedChanges' => YesNo::tryFrom(data_get($parameters, 'anticipatedChanges')),
        ]));
    }
}
