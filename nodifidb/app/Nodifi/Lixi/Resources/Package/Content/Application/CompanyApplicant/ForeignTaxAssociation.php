<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Enum\ForeignTaxAssociationStatus;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\ForeignTaxAssociation\Detail;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ForeignTaxAssociation extends FlexibleDataTransferObject
{
    public ?Detail $detail;

    public ?Polar $selfCertificationDeclaration;

    public ?ForeignTaxAssociationStatus $status;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'selfCertificationDeclaration' => Polar::tryFrom(data_get($parameters, 'selfCertificationDeclaration')),
            'status' => ForeignTaxAssociationStatus::tryFrom(data_get($parameters, 'status')),
        ]));
    }
}
