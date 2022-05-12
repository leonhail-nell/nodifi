<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\AccessType;
use App\Nodifi\Lixi\Enum\PreferredCorrespondence;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PreferredCorrespondent extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_Correspondent;

    public ?AccessType $accessType;

    public ?PreferredCorrespondence $preferredCorrespondence;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'accessType' => AccessType::tryFrom(data_get($parameters, 'accessType')),
            'preferredCorrespondence' => PreferredCorrespondence::tryFrom(data_get($parameters, 'preferredCorrespondence')),
        ]));
    }
}
