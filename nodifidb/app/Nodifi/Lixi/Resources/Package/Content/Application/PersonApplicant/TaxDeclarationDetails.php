<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class TaxDeclarationDetails extends FlexibleDataTransferObject
{
    public string $alreadyProvided;

    public string $exemptionCategory;

    public string $selfCertificationDeclaration;

    public int $taxFileNumber;

    public string $undeclared;
}
