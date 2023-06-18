<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Current;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Address;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\StandardEmployment as BaseStandardEmployment;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\StandardEmployment\PointOfContact;
use App\Lenders\Integrations\FinanceOne\Enum\Basis;
use App\Models\Application\Income;

final class StandardEmployment extends BaseStandardEmployment
{
    public static function fromIncome(Income $income): self
    {
        return new self([
            'duration' => $income->duration_in_months,
            'basis' => Basis::fromNodifi($income->employment_job_status),
            'occupation' => $income->job_title,
            'employerName' => $income->employer_name,
            'contact' => PointOfContact::fromIncome($income),
            'address' => Address::fromAddress($income->address),
            'endDate' => null,
        ]);
    }
}
