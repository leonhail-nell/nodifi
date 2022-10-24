<?php

namespace App\Nodifi\Lenders\Requests;

use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Lenders\DataTransferObjects\RunQuoteResponse;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Validator;
use Sammyjo20\Saloon\Http\SaloonRequest;
use Sammyjo20\Saloon\Http\SaloonResponse;

abstract class LenderQuoteRequest extends SaloonRequest
{
    protected Application $application;

    public function __construct(Application $application)
    {
        $this->application = $application;

        $this->validate();
    }

    abstract protected function payload(): array;

    abstract protected function castToDto(SaloonResponse $response): RunQuoteResponse;

    protected function occupancy(Person $applicant, ?OccupancySituation $situation = null): ?Occupancy
    {
        $situation ??= OccupancySituation::current();

        return $applicant->occupancies->firstWhere('occupancy_situation', $situation->value);
    }

    protected function income(Person $applicant, ?IncomeSituation $situation = null): ?Income
    {
        $situation ??= IncomeSituation::current();

        return $applicant->incomes->firstWhere('income_situation', $situation->value);
    }

    protected function inMonths(?int $months, ?string $start): ?int
    {
        if (! blank($months)) {
            return $months;
        }

        if (is_null($start)) {
            return null;
        }

        return Date::parse($start)->diffInMonths();
    }

    protected function inYears(?int $months, ?string $start): ?int
    {
        $months = $this->inMonths($months, $start);

        if (is_null($months)) {
            return null;
        }

        return Date::parse($start)->diffInYears();
    }

    protected function rules(): array
    {
        return [];
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validate(): void
    {
        Validator::validate($this->payload(), $this->rules());
    }
}
