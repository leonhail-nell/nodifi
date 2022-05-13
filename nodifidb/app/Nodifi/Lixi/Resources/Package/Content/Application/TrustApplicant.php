<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Resources\Business;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class TrustApplicant extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?Polar $governmentOrganisation;

    public ?string $trustName;

    public ?Business $business;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\Trustee[]|null */
    public ?array $trustee;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'governmentOrganisation' => Polar::tryFrom(data_get($parameters, 'governmentOrganisation')),
        ]));
    }
}
