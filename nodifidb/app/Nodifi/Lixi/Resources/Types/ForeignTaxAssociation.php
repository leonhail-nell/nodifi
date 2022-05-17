<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Enum\ForeignTaxAssociationStatus;
use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ForeignTaxAssociation extends FlexibleDataTransferObject
{
    public ?ForeignTaxAssociationStatus $status;

    public ?YesNo $selfCertificationDeclaration;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'selfCertificationDeclaration' => YesNo::tryFrom(data_get($parameters, 'selfCertificationDeclaration')),
            'status' => ForeignTaxAssociationStatus::tryFrom(data_get($parameters, 'status')),
        ]));
    }
}
