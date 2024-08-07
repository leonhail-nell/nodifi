<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee\Guarantor;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class ServicingGuarantee extends LixiDataTransferObject
{
    public ?YesNo $confirmIsBenefitToFamily;

    public ?YesNo $confirmRelationshipToBorrower;

    public ?YesNo $confirmUnderstandsBorrowerReliance;

    public ?YesNo $confirmUnderstandsRepaymentsRequired;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'confirmIsBenefitToFamily' => YesNo::tryFrom(data_get($parameters, 'confirmIsBenefitToFamily')),
            'confirmRelationshipToBorrower' => YesNo::tryFrom(data_get($parameters, 'confirmRelationshipToBorrower')),
            'confirmUnderstandsBorrowerReliance' => YesNo::tryFrom(data_get($parameters, 'confirmUnderstandsBorrowerReliance')),
            'confirmUnderstandsRepaymentsRequired' => YesNo::tryFrom(data_get($parameters, 'confirmUnderstandsRepaymentsRequired')),
        ]));
    }
}
