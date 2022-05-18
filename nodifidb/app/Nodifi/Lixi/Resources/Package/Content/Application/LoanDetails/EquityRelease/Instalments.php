<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\EquityRelease;

use App\Nodifi\Lixi\Enum\InstalmentsFrequency;
use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Instalments extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $amountPerInstalment;

    public ?InstalmentsFrequency $frequency;

    /** @var float|int|null */
    public $indexRate;

    public ?YesNo $indexed;

    public ?int $numberOfInstalments;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'frequency' => InstalmentsFrequency::tryFrom(data_get($parameters, 'frequency')),
            'indexed' => YesNo::tryFrom(data_get($parameters, 'indexed')),
        ]));
    }
}
