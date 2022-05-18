<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DSH extends FlexibleDataTransferObject
{
    public ?string $assignmentCertificate;

    public ?string $entitlementCertificate;

    public ?string $fileNumber;

    public ?YesNo $subsidised;

    public ?YesNo $supplement;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'subsidised' => YesNo::tryFrom(data_get($parameters, 'subsidised')),
            'supplement' => YesNo::tryFrom(data_get($parameters, 'supplement')),
        ]));
    }
}
