<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class FeaturesSelected extends LixiDataTransferObject
{
    public ?YesNo $chequeBook;

    public ?YesNo $creditCard;

    public ?YesNo $debitCard;

    public ?YesNo $depositBook;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\FeaturesSelected\ExtraFeature[]|null */
    public ?array $extraFeature;

    public ?YesNo $holidayLeave;

    public ?YesNo $offset;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\FeaturesSelected\OffsetAccount[]|null */
    public ?array $offsetAccount;

    /** @var float|int|null */
    public $offsetPercentage;

    public ?YesNo $parentalLeave;

    public ?YesNo $partialOffset;

    public ?YesNo $portability;

    public ?YesNo $progressiveDraw;

    public ?YesNo $rateLock;

    public ?YesNo $redraw;

    public ?YesNo $splitLoan;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'chequeBook' => YesNo::tryFrom(data_get($parameters, 'chequeBook')),
            'creditCard' => YesNo::tryFrom(data_get($parameters, 'creditCard')),
            'debitCard' => YesNo::tryFrom(data_get($parameters, 'debitCard')),
            'depositBook' => YesNo::tryFrom(data_get($parameters, 'depositBook')),
            'holidayLeave' => YesNo::tryFrom(data_get($parameters, 'holidayLeave')),
            'offset' => YesNo::tryFrom(data_get($parameters, 'offset')),
            'parentalLeave' => YesNo::tryFrom(data_get($parameters, 'parentalLeave')),
            'partialOffset' => YesNo::tryFrom(data_get($parameters, 'partialOffset')),
            'portability' => YesNo::tryFrom(data_get($parameters, 'portability')),
            'progressiveDraw' => YesNo::tryFrom(data_get($parameters, 'progressiveDraw')),
            'rateLock' => YesNo::tryFrom(data_get($parameters, 'rateLock')),
            'redraw' => YesNo::tryFrom(data_get($parameters, 'redraw')),
            'splitLoan' => YesNo::tryFrom(data_get($parameters, 'splitLoan')),
        ]));
    }
}
