<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\EquityRelease\AccommodationBond;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\EquityRelease\Amount;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\EquityRelease\Instalments;

class EquityRelease extends LixiDataTransferObject
{
    public ?AccommodationBond $accommodationBond;

    public ?Amount $amount;

    public ?Instalments $instalments;

    public ?YesNo $protectedEquity;

    /** @var float|int|null */
    public $protectedEquityPercentage;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'protectedEquity' => YesNo::tryFrom(data_get($parameters, 'protectedEquity')),
        ]));
    }
}
