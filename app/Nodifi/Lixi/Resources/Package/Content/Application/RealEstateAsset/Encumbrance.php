<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\RealEstateAssetEncumbrance;
use App\Nodifi\Lixi\Enum\SecurityPriority;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class Encumbrance extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Encumbrance\AssociatedDealings[]|null */
    public ?array $associatedDealings;

    public ?string $description;

    public ?RealEstateAssetEncumbrance $encumbranceType;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Encumbrance\InFavourOf[]|null */
    public ?array $inFavourOf;

    public ?int $numericPriority;

    public ?string $otherEncumbranceType;

    public ?SecurityPriority $priority;

    /** @var float|int|null */
    public $priorityAmount;

    public ?string $registeredNumber;

    public ?CarbonInterface $registrationDate;

    public ?YesNo $toBeDischarged;

    public ?string $x_Title;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'encumbranceType' => RealEstateAssetEncumbrance::tryFrom(data_get($parameters, 'encumbranceType')),
            'priority' => SecurityPriority::tryFrom(data_get($parameters, 'priority')),
            'registrationDate' => $this->parseDate(data_get($parameters, 'registrationDate')),
            'toBeDischarged' => YesNo::tryFrom(data_get($parameters, 'toBeDischarged')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Title',
        ];
    }
}
