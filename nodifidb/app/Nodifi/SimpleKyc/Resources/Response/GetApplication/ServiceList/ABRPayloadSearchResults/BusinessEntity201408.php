<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults;

use App\Nodifi\SimpleKyc\Concerns\NormaliseArray;
use App\Nodifi\SimpleKyc\Resources\EffectivityMeta;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BusinessEntity201408 extends FlexibleDataTransferObject
{
    use NormaliseArray;

    public string $recordLastUpdatedDate;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults\ABN[] */
    public array $ABN;

    public EffectivityMeta $entityStatus;

    public string $ASICNumber;

    public EntityType $entityType;

    public ?EffectivityMeta $goodsAndServicesTax;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\EntityName[] */
    public array $mainName;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\EntityName[] */
    public array $mainTradingName;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\EntityName[] */
    public ?array $otherTradingName;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults\MainBusinessPhysicalAddress[] */
    public array $mainBusinessPhysicalAddress;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults\CharityType[] */
    public array $charityType;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults\TaxConcessionCharityEndorsement[] */
    public array $taxConcessionCharityEndorsement;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\EntityName[] */
    public array $businessName;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults\DgrFund[] */
    public array $dgrFund;

    public ?EffectivityMeta $ACNCRegistration;

    public function __construct(array $parameters)
    {
        $parameters['ABN'] = $this->normaliseArray(data_get($parameters, 'ABN', []), 'identifierValue');
        $parameters['mainName'] = $this->normaliseArray(data_get($parameters, 'mainName', []), 'organisationName');
        $parameters['mainTradingName'] = $this->normaliseArray(data_get($parameters, 'mainTradingName', []), 'organisationName');
        $parameters['otherTradingName'] = $this->normaliseArray(data_get($parameters, 'otherTradingName', []), 'organisationName');
        $parameters['mainBusinessPhysicalAddress'] = $this->normaliseArray(data_get($parameters, 'mainBusinessPhysicalAddress', []), 'stateCode');
        $parameters['charityType'] = $this->normaliseArray(data_get($parameters, 'charityType', []), 'charityTypeDescription');
        $parameters['businessName'] = $this->normaliseArray(data_get($parameters, 'businessName', []), 'organisationName');
        $parameters['taxConcessionCharityEndorsement'] = $this->normaliseArray(data_get($parameters, 'taxConcessionCharityEndorsement', []), 'organisationName');
        $parameters['dgrFund'] = $this->normaliseArray(data_get($parameters, 'dgrFund', []), 'dgrFundName');

        parent::__construct($parameters);
    }
}
