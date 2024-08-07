<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class SecurityAgreement extends LixiDataTransferObject
{
    public ?YesNo $held;

    /** @var \App\Nodifi\Lixi\Resources\Types\SecurityAgreement\TermsAndConditions[]|null */
    public ?array $termsAndConditions;

    public ?YesNo $toBeDischarged;

    public ?string $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'held' => YesNo::tryFrom(data_get($parameters, 'held')),
        ]));
    }
}
