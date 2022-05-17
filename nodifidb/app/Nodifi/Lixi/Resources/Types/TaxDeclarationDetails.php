<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Enum\TaxDeclarationExemptionCategory;
use App\Nodifi\Lixi\Enum\TfnNotProvidedReason;
use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class TaxDeclarationDetails extends FlexibleDataTransferObject
{
    public ?TaxDeclarationExemptionCategory $exemptionCategory;

    public ?TfnNotProvidedReason $reasonNotProvided;

    public ?YesNo $alreadyProvided;

    public ?YesNo $selfCertificationDeclaration;

    public ?YesNo $undeclared;

    public ?int $taxFileNumber;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'alreadyProvided' => YesNo::tryFrom(data_get($parameters, 'alreadyProvided')),
            'exemptionCategory' => TaxDeclarationExemptionCategory::tryFrom(data_get($parameters, 'exemptionCategory')),
            'reasonNotProvided' => TfnNotProvidedReason::tryFrom(data_get($parameters, 'reasonNotProvided')),
        ]));
    }
}
