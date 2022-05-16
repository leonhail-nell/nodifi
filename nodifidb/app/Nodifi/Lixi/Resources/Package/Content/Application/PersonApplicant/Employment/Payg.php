<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\EmploymentStatus;
use App\Nodifi\Lixi\Enum\PaygBasis;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\Payg\Income;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Payg extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_Employer;

    public ?PaygBasis $basis;

    public ?string $industryCode;

    public ?EmploymentStatus $status;

    public ?Income $income;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'basis' => PaygBasis::tryFrom(data_get($parameters, 'basis')),
            'status' => EmploymentStatus::tryFrom(data_get($parameters, 'status')),
        ]));
    }
}
