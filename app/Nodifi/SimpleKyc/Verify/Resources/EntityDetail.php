<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Illuminate\Support\Str;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class EntityDetail extends FlexibleDataTransferObject
{
    public string $name;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\Source[] */
    public array $sources;

    public EntityDetails $entityDetails;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\Name[] */
    public array $formerNames;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\Name[] */
    public array $businessNames;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\Name[] */
    public array $tradingNames;

    public AbrHistoricalDetails $abrHistoricalDetails;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\AsicCheck[] */
    public array $primaryCustomerCheckedAsic;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\AsicCheck[] */
    public array $ultimateBosCheckedAsic;

    public ?AcncDetails $acncDetails;

    public ?OwnershipStructure $ownershipStructure;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\OfficerRole[] */
    public array $officerRoles;

    public ?AdditionalInformation $additionalInformation;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\GeneralEnquiry[] */
    public array $generalEnquiries;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\AsicDocument[] */
    public array $documentsLodgedWithAsic;

    public ?Austrac $austrac;

    public ?FairTrading $fairTrading;

    public ?Trust $trusts;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\ProfessionalRegisterVerification[] */
    public array $professionalRegisterVerification;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'ownershipStructure' => data_get($parameters, 'ownershipStructure') ?: null,
            'tradingNames' => data_get($parameters, 'tradingNames', []),
            'acncDetails' => data_get($parameters, 'acncDetails') ?: null,
            'additionalInformation' => data_get($parameters, 'additionalInformation') ?: null,
            'austrac' => data_get($parameters, 'austrac') ?: null,
            'fairTrading' => data_get($parameters, 'fairTrading') ?: null,
            'trusts' => data_get($parameters, 'trusts') ?: null,
        ] + $parameters);
    }

    public function sanitisedName(): string
    {
        return Str::of($this->name)
            ->squish()
            ->substr(0, 256)
            ->title()
            ->toString();
    }
}
