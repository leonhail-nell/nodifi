<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\DataTransferObjects;

use App\Lenders\DataTransferObjects\SubmitApplicationRequest as BaseSubmitApplicationRequest;
use App\Lenders\Integrations\SocietyOne\Enum\Lookups\EmploymentType;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;

abstract class SubmitApplicationRequest extends BaseSubmitApplicationRequest
{
    protected static function term(?int $termInMonths): int
    {
        return [
            12 => 2,
            24 => 2,
            48 => 5,
            60 => 5,
            72 => 7,
            84 => 7,
        ][$termInMonths] ?? 3;
    }

    protected static function employmentJobStatus(Person $primaryPerson, Income $currentIncome): ?EmploymentType
    {
        $employmentJobStatus = data_get($currentIncome, 'employment_job_status');
        $partKind = data_get($primaryPerson, 'parentParts.0.kind.name');

        if (! blank($employmentJobStatus)) {
            return EmploymentType::fromNodifi($employmentJobStatus);
        }

        if (in_array(Part::tryFrom($partKind), [
            Part::director(),
            Part::beneficialOwner(),
            Part::partner(),
        ])) {
            return EmploymentType::selfEmployed();
        }

        return EmploymentType::currentlyUnemployed();
    }
}
