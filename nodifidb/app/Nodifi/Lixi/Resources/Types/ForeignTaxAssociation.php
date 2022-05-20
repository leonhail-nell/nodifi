<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Enum\ForeignTaxAssociationStatus;
use App\Nodifi\Lixi\Enum\YesNo;

class ForeignTaxAssociation extends LixiDataTransferObject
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
