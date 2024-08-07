<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\GeneralSecurityAgreementType;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Types\Duration;

class GeneralSecurityAgreement extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?Duration $duration;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\GeneralSecurityAgreement\Grantor[]|null */
    public ?array $grantor;

    public ?GeneralSecurityAgreementType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'type' => GeneralSecurityAgreementType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
