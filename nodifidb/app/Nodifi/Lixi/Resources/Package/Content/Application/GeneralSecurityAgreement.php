<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\GeneralSecurityAgreementType;
use App\Nodifi\Lixi\Resources\Duration;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class GeneralSecurityAgreement extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?GeneralSecurityAgreementType $type;

    public ?Duration $duration;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => GeneralSecurityAgreementType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
