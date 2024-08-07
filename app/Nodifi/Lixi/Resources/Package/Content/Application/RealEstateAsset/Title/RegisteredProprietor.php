<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Title;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\Holding;
use App\Nodifi\Lixi\Enum\ReasonForDifferentName;
use App\Nodifi\Lixi\Enum\SurvivorshipStatus;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class RegisteredProprietor extends LixiDataTransferObject
{
    use Sequenced;

    public ?YesNo $changeNameFormRequired;

    public ?string $name;

    public ?string $otherDetails;

    public ?string $ownerShare;

    public ?Holding $ownershipType;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Title\RegisteredProprietor\Proprietors[]|null */
    public ?array $proprietors;

    public ?ReasonForDifferentName $reasonForDifferentName;

    public ?SurvivorshipStatus $survivorshipStatus;

    public ?string $totalShare;

    public ?string $x_RegisteredProprietor;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'changeNameFormRequired' => YesNo::tryFrom(data_get($parameters, 'changeNameFormRequired')),
            'ownershipType' => Holding::tryFrom(data_get($parameters, 'ownershipType')),
            'reasonForDifferentName' => ReasonForDifferentName::tryFrom(data_get($parameters, 'reasonForDifferentName')),
            'survivorshipStatus' => SurvivorshipStatus::tryFrom(data_get($parameters, 'survivorshipStatus')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_RegisteredProprietor',
        ];
    }
}
