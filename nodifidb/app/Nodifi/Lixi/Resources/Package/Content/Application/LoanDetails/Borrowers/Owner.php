<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Borrowers;

use App\Nodifi\Lixi\Enum\AccessType;
use App\Nodifi\Lixi\Enum\PreferredCorrespondence;
use App\Nodifi\Lixi\Resources\Owner as BaseOwner;

class Owner extends BaseOwner
{
    public ?AccessType $accessType;

    public ?PreferredCorrespondence $preferredCorrespondence;

    public ?string $relationshipTypeCode;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'accessType' => AccessType::tryFrom(data_get($parameters, 'accessType')),
            'preferredCorrespondence' => PreferredCorrespondence::tryFrom(data_get($parameters, 'preferredCorrespondence')),
        ]));
    }
}
