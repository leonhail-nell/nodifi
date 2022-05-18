<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\EquityRelease\AccommodationBond;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\EquityRelease\Amount;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\EquityRelease\Instalments;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class EquityRelease extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $protectedEquityPercentage;

    public ?AccommodationBond $accommodationBond;

    public ?Amount $amount;

    public ?Instalments $instalments;

    public ?YesNo $protectedEquity;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'protectedEquity' => YesNo::tryFrom(data_get($parameters, 'protectedEquity')),
        ]));
    }
}
