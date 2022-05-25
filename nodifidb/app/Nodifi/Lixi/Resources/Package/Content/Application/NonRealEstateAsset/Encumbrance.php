<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\NonRealEstateAssetEncumbrance;
use App\Nodifi\Lixi\Enum\NonRealEstateSecurityPriority;
use DateTimeImmutable;
use Carbon\CarbonImmutable;

class Encumbrance extends LixiDataTransferObject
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

    public ?CarbonImmutable $registrationDate;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'encumbranceType' => NonRealEstateAssetEncumbrance::tryFrom(data_get($parameters, 'encumbranceType')),
            'priority' => NonRealEstateSecurityPriority::tryFrom(data_get($parameters, 'priority')),
            'registrationDate' => $this->parseDate(data_get($parameters, 'registrationDate')),
        ]));
    }
}
