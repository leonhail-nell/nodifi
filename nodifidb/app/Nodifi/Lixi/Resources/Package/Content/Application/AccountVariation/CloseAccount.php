<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CloseAccount extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $payoutAmount;

    public ?YesNo $destroyCard;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'destroyCard' => YesNo::tryFrom(data_get($parameters, 'destroyCard')),
        ]));
    }
}
