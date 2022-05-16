<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\ForeignTaxAssociation;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\CountryCode;
use App\Nodifi\Lixi\Enum\ForeignTaxAssociationStatus;
use App\Nodifi\Lixi\Enum\TinNotProvidedReason;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Detail extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?CountryCode $country;

    public ?ForeignTaxAssociationStatus $status;

    public ?TinNotProvidedReason $TINNotProvidedReason;

    public ?string $TINNotProvidedReasonDetail;

    public ?string $taxIdentificationNumber;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'country' => CountryCode::tryFrom(data_get($parameters, 'country')),
            'status' => ForeignTaxAssociationStatus::tryFrom(data_get($parameters, 'status')),
            'TINNotProvidedReason' => TinNotProvidedReason::tryFrom(data_get($parameters, 'TINNotProvidedReason')),
        ]));
    }
}
