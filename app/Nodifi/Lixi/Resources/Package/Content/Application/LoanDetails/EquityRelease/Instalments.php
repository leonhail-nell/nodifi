<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\EquityRelease;

use App\Nodifi\Lixi\Enum\InstalmentsFrequency;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Instalments extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $amountPerInstalment;

    public ?InstalmentsFrequency $frequency;

    public ?YesNo $indexed;

    /** @var float|int|null */
    public $indexRate;

    public ?int $numberOfInstalments;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'frequency' => InstalmentsFrequency::tryFrom(data_get($parameters, 'frequency')),
            'indexed' => YesNo::tryFrom(data_get($parameters, 'indexed')),
        ]));
    }
}
