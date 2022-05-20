<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Enum\YesNo;

class CloseAccount extends LixiDataTransferObject
{
    public ?YesNo $destroyCard;

    /** @var float|int|null */
    public $payoutAmount;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'destroyCard' => YesNo::tryFrom(data_get($parameters, 'destroyCard')),
        ]));
    }
}
