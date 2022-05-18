<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\OtherExpense;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Arrears extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $amount;

    public ?YesNo $toBePaidOut;

    public ?int $numberOfMissedPayments;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'toBePaidOut' => YesNo::tryFrom(data_get($parameters, 'toBePaidOut')),
        ]));
    }
}
