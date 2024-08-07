<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Enum\ForeignTaxAssociationStatus;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class ForeignTaxAssociation extends LixiDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Types\ForeignTaxAssociation\Detail[]|null */
    public ?array $detail;

    public ?YesNo $selfCertificationDeclaration;

    public ?ForeignTaxAssociationStatus $status;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'selfCertificationDeclaration' => YesNo::tryFrom(data_get($parameters, 'selfCertificationDeclaration')),
            'status' => ForeignTaxAssociationStatus::tryFrom(data_get($parameters, 'status')),
        ]));
    }
}
