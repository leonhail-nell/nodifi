<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\PlanType;
use App\Nodifi\Lixi\Enum\TenureType;
use App\Nodifi\Lixi\Enum\TitleSystem;
use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Title extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?PlanType $planType;

    public ?TenureType $tenureType;

    public ?TitleSystem $titleSystem;

    public ?YesNo $duplicateTitleIssued;

    public ?YesNo $unregisteredLand;

    public ?YesNo $unregisteredPlan;

    public ?string $autoConsol;

    public ?string $block;

    public ?string $county;

    public ?string $district;

    public ?string $extent;

    public ?string $folio;

    public ?string $location;

    public ?string $lot;

    public ?string $lotPlan;

    public ?string $otherDetails;

    public ?string $parcel;

    public ?string $parish;

    public ?string $plan;

    public ?string $realPropertyDescriptor;

    public ?string $register;

    public ?string $section;

    public ?string $titleReference;

    public ?string $unit;

    public ?string $volume;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Title\RegisteredProprietor[]|null */
    public ?array $registeredProprietor;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'duplicateTitleIssued' => YesNo::tryFrom(data_get($parameters, 'duplicateTitleIssued')),
            'planType' => PlanType::tryFrom(data_get($parameters, 'planType')),
            'tenureType' => TenureType::tryFrom(data_get($parameters, 'tenureType')),
            'titleSystem' => TitleSystem::tryFrom(data_get($parameters, 'titleSystem')),
            'unregisteredLand' => YesNo::tryFrom(data_get($parameters, 'unregisteredLand')),
            'unregisteredPlan' => YesNo::tryFrom(data_get($parameters, 'unregisteredPlan')),
        ]));
    }
}
