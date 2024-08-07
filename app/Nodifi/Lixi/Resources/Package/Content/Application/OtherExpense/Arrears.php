<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\OtherExpense;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Arrears extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $amount;

    public ?int $numberOfMissedPayments;

    public ?YesNo $toBePaidOut;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'toBePaidOut' => YesNo::tryFrom(data_get($parameters, 'toBePaidOut')),
        ]));
    }
}
