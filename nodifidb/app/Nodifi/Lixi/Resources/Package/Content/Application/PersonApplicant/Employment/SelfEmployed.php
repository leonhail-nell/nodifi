<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\EmploymentStatus;
use App\Nodifi\Lixi\Enum\SelfEmployedBasis;
use App\Nodifi\Lixi\Resources\Duration;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Business;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\DeclaredIncome;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SelfEmployed extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?SelfEmployedBasis $basis;

    public ?EmploymentStatus $status;

    public ?Business $business;

    public ?DeclaredIncome $declaredIncome;

    public ?Duration $duration;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'basis' => SelfEmployedBasis::tryFrom(data_get($parameters, 'basis')),
            'status' => EmploymentStatus::tryFrom(data_get($parameters, 'status')),
        ]));
    }
}
