<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\RealEstateAssetEncumbrance;
use App\Nodifi\Lixi\Enum\SecurityPriority;
use App\Nodifi\Lixi\Enum\YesNo;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Encumbrance extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_Title;

    /** @var float|int|null */
    public $priorityAmount;

    public ?DateTimeImmutable $registrationDate;

    public ?RealEstateAssetEncumbrance $encumbranceType;

    public ?SecurityPriority $priority;

    public ?YesNo $toBeDischarged;

    public ?string $description;

    public ?string $registeredNumber;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Encumbrance\InFavourOf[]|null */
    public ?array $inFavourOf;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'encumbranceType' => RealEstateAssetEncumbrance::tryFrom(data_get($parameters, 'encumbranceType')),
            'priority' => SecurityPriority::tryFrom(data_get($parameters, 'priority')),
            'registrationDate' => $this->parseDate(data_get($parameters, 'registrationDate')),
            'toBeDischarged' => YesNo::tryFrom(data_get($parameters, 'toBeDischarged')),
        ]));
    }
}
