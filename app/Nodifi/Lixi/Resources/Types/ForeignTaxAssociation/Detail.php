<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types\ForeignTaxAssociation;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\CountryCode;
use App\Nodifi\Lixi\Enum\ForeignTaxAssociationStatus;
use App\Nodifi\Lixi\Enum\TaxIdentificationNumberType;
use App\Nodifi\Lixi\Enum\TinNotProvidedReason;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Detail extends LixiDataTransferObject
{
    use Sequenced;

    public ?CountryCode $country;

    public ?ForeignTaxAssociationStatus $status;

    public ?string $taxIdentificationNumber;

    public ?TaxIdentificationNumberType $taxIdentificationNumberType;

    public ?TinNotProvidedReason $TINNotProvidedReason;

    public ?string $TINNotProvidedReasonDetail;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'TINNotProvidedReason' => TinNotProvidedReason::tryFrom(data_get($parameters, 'TINNotProvidedReason')),
            'country' => CountryCode::tryFrom(data_get($parameters, 'country')),
            'status' => ForeignTaxAssociationStatus::tryFrom(data_get($parameters, 'status')),
            'taxIdentificationNumberType' => TaxIdentificationNumberType::tryFrom(data_get($parameters, 'taxIdentificationNumberType')),
        ]));
    }
}
