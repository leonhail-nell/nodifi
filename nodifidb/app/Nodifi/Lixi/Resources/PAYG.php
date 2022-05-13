<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\EmploymentStatus;
use App\Nodifi\Lixi\Enum\PAYGBasis;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PAYG extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_Employer;

    public ?PAYGBasis $basis;

    public ?string $industryCode;

    public ?EmploymentStatus $status;

    public ?Income $income;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'basis' => PAYGBasis::tryFrom(data_get($parameters, 'basis')),
            'status' => EmploymentStatus::tryFrom(data_get($parameters, 'status')),
        ]));
    }
}
