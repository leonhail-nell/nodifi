<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class EntitiesDetail extends FlexibleDataTransferObject
{
    public string $name;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\Sources[] */
    public array $sources;

    public EntityDetails $entityDetails;

    public $formerNames;

    /** @var \App\Nodifi\SimpleKyc\Resources\EffectivityMeta[] */
    public array $businessNames;

    /** @var \App\Nodifi\SimpleKyc\Resources\EffectivityMeta[] */
    public array $tradingNames;

    public AbrHistoricalDetails $abrHistoricalDetails;

    public $primaryCustomerCheckedAsic;

    public $ultimateBosCheckedAsic;

    public $acncDetails;

    public ?OwnershipStructure $ownershipStructure;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\OfficerRoles[] */
    public array $officerRoles;

    public AdditionalInformation $additionalInformation;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\GeneralEnquiries[] */
    public array $generalEnquiries;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\DocumentsLodgedWithAsic[] */
    public array $documentsLodgedWithAsic;

    public $austrac;

    public $fairTrading;

    public $trusts;

    public $professionalRegisterVerification;
}
