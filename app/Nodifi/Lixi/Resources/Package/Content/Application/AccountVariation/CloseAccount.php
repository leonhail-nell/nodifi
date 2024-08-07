<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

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
