<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\EstateType;
use App\Nodifi\Lixi\Enum\PlanType;
use App\Nodifi\Lixi\Enum\TenureType;
use App\Nodifi\Lixi\Enum\TitleSubType;
use App\Nodifi\Lixi\Enum\TitleSystem;
use App\Nodifi\Lixi\Enum\VolumeTenureType;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class Title extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Title\AdditionalInformation[]|null */
    public ?array $additionalInformation;

    public ?string $autoConsol;

    public ?string $block;

    public ?string $county;

    public ?string $district;

    public ?YesNo $duplicateTitleIssued;

    public ?string $editionNumber;

    public ?EstateType $estateType;

    public ?string $extent;

    public ?string $folio;

    public ?CarbonInterface $issueDate;

    public ?string $location;

    public ?string $lot;

    public ?string $lotPlan;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Title\Notation[]|null */
    public ?array $notation;

    public ?string $otherDetails;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Title\OwnershipDealing[]|null */
    public ?array $ownershipDealing;

    public ?string $parcel;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Title\Parcels[]|null */
    public ?array $parcels;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Title\ParentTitle[]|null */
    public ?array $parentTitle;

    public ?string $parish;

    public ?string $plan;

    public ?PlanType $planType;

    public ?string $portion;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Title\PreviousTitle[]|null */
    public ?array $previousTitle;

    public ?string $realPropertyDescriptor;

    public ?string $register;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Title\RegisteredProprietor[]|null */
    public ?array $registeredProprietor;

    public ?int $requestNumber;

    public ?string $section;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Title\SecurityInformation[]|null */
    public ?array $securityInformation;

    public ?TenureType $tenureType;

    public ?string $titleReference;

    public ?TitleSubType $titleSubType;

    public ?TitleSystem $titleSystem;

    public ?string $unit;

    public ?YesNo $unregisteredLand;

    public ?YesNo $unregisteredPlan;

    public ?string $volume;

    public ?VolumeTenureType $volumeTenureType;

    public ?string $warning;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'duplicateTitleIssued' => YesNo::tryFrom(data_get($parameters, 'duplicateTitleIssued')),
            'estateType' => EstateType::tryFrom(data_get($parameters, 'estateType')),
            'issueDate' => $this->parseDate(data_get($parameters, 'issueDate')),
            'planType' => PlanType::tryFrom(data_get($parameters, 'planType')),
            'tenureType' => TenureType::tryFrom(data_get($parameters, 'tenureType')),
            'titleSubType' => TitleSubType::tryFrom(data_get($parameters, 'titleSubType')),
            'titleSystem' => TitleSystem::tryFrom(data_get($parameters, 'titleSystem')),
            'unregisteredLand' => YesNo::tryFrom(data_get($parameters, 'unregisteredLand')),
            'unregisteredPlan' => YesNo::tryFrom(data_get($parameters, 'unregisteredPlan')),
            'volumeTenureType' => VolumeTenureType::tryFrom(data_get($parameters, 'volumeTenureType')),
        ]));
    }
}
