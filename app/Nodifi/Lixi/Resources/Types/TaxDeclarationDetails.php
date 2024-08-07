<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Enum\TaxDeclarationExemptionCategory;
use App\Nodifi\Lixi\Enum\TfnNotProvidedReason;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class TaxDeclarationDetails extends LixiDataTransferObject
{
    public ?YesNo $alreadyProvided;

    public ?TaxDeclarationExemptionCategory $exemptionCategory;

    public ?TfnNotProvidedReason $reasonNotProvided;

    public ?YesNo $selfCertificationDeclaration;

    public ?int $taxFileNumber;

    public ?YesNo $undeclared;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'alreadyProvided' => YesNo::tryFrom(data_get($parameters, 'alreadyProvided')),
            'exemptionCategory' => TaxDeclarationExemptionCategory::tryFrom(data_get($parameters, 'exemptionCategory')),
            'reasonNotProvided' => TfnNotProvidedReason::tryFrom(data_get($parameters, 'reasonNotProvided')),
        ]));
    }
}
