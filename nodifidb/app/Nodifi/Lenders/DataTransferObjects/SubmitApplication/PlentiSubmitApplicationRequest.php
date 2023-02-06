<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication;

use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\Lookups\Plenti\EmploymentType;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplicationRequest;

abstract class PlentiSubmitApplicationRequest extends SubmitApplicationRequest
{
    protected static function employmentType(Person $primaryPerson): ?EmploymentType
    {
        $primaryPersonCurrentIncome = $primaryPerson->incomes->first->isCurrent();

        if ($jobStatus = data_get($primaryPersonCurrentIncome, 'employment_job_status')) {
            return EmploymentType::fromNodifi($jobStatus);
        }

        if (in_array(Part::tryFrom(data_get($primaryPerson, 'parentParts.0.kind_id')), [
            Part::director(),
            Part::beneficialOwner(),
            Part::partner(),
        ])) {
            return EmploymentType::selfEmployed();
        }

        return EmploymentType::currentlyUnemployed();
    }
}
