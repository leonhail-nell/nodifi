<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\GuarantorAccessType;
use App\Nodifi\Lixi\Enum\PreferredCorrespondence;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Guarantor extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_Guarantor;

    public ?GuarantorAccessType $accessType;

    public ?PreferredCorrespondence $preferreredCorrespondence;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'accessType' => GuarantorAccessType::tryFrom(data_get($parameters, 'accessType')),
            'preferreredCorrespondence' => PreferredCorrespondence::tryFrom(data_get($parameters, 'preferreredCorrespondence')),
        ]));
    }
}
