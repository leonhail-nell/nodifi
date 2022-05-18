<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\NonRealEstateAssetEncumbrance;
use App\Nodifi\Lixi\Enum\NonRealEstateSecurityPriority;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Encumbrance extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $description;

    public ?NonRealEstateAssetEncumbrance $encumbranceType;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Encumbrance\InFavourOf[]|null */
    public ?array $inFavourOf;

    public ?NonRealEstateSecurityPriority $priority;

    public ?string $registeredNumber;

    public ?DateTimeImmutable $registrationDate;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'encumbranceType' => NonRealEstateAssetEncumbrance::tryFrom(data_get($parameters, 'encumbranceType')),
            'priority' => NonRealEstateSecurityPriority::tryFrom(data_get($parameters, 'priority')),
            'registrationDate' => $this->parseDate(data_get($parameters, 'registrationDate')),
        ]));
    }
}
