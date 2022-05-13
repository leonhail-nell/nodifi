<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\EncumbranceAction;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Encumbrance extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?DateTimeImmutable $dateMortgageWasSigned;

    public ?EncumbranceAction $encumbranceAction;

    public ?float $stampDutyAmount;

    public ?DateTimeImmutable $stampDutyDate;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'dateMortgageWasSigned' => $this->parseDate(data_get($parameters, 'dateMortgageWasSigned')),
            'encumbranceAction' => EncumbranceAction::tryFrom(data_get($parameters, 'encumbranceAction')),
            'stampDutyAmount' => $this->parseDate(data_get($parameters, 'stampDutyAmount')),
        ]));
    }
}
