<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class DSH extends LixiDataTransferObject
{
    public ?string $assignmentCertificate;

    public ?string $entitlementCertificate;

    public ?string $fileNumber;

    public ?YesNo $subsidised;

    public ?YesNo $supplement;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'subsidised' => YesNo::tryFrom(data_get($parameters, 'subsidised')),
            'supplement' => YesNo::tryFrom(data_get($parameters, 'supplement')),
        ]));
    }
}
