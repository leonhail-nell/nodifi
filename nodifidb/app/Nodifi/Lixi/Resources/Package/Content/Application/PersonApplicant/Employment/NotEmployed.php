<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\EmploymentStatus;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\NotEmployed\Income;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class NotEmployed extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?Polar $homeDuties;

    public ?Polar $onBenefits;

    public ?Polar $retired;

    public ?EmploymentStatus $employmentStatus;

    public ?Polar $student;

    public ?Income $income;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'homeDuties' => Polar::tryFrom(data_get($parameters, 'homeDuties')),
            'onBenefits' => Polar::tryFrom(data_get($parameters, 'onBenefits')),
            'retired' => Polar::tryFrom(data_get($parameters, 'retired')),
            'employmentStatus' => EmploymentStatus::tryFrom(data_get($parameters, 'employmentStatus')),
            'student' => Polar::tryFrom(data_get($parameters, 'student')),
        ]));
    }
}
