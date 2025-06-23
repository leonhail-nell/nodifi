<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Data\Forms\IncomeForm;

use App\ApplicationForms\Incomes\Requests\SaveIncomeRequest;
use App\Data\Data;
use App\Enums\YesNo;
use App\Models\Application\Income;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IndividualIncomeData extends Data
{
    public function __construct(
        public ?CarbonInterface $startDate,
        public ?CarbonInterface $endDate,
        public ?bool $onProbation,
        public ?EmploymentJobStatus $employmentStatus,
        public string $jobTitle,
    ) {}

    public static function fromRequest(SaveIncomeRequest $request): self
    {
        return new static(
            startDate: $request->localDate('individualIncome.startDate'),
            endDate: $request->localDate('individualIncome.endDate'),
            onProbation: $request->input('individualIncome.onProbation'),
            employmentStatus: EmploymentJobStatus::whenFilled($request->input('individualIncome.employmentStatus')),
            jobTitle: $request->input('individualIncome.jobTitle') ?: '',
        );
    }

    public static function fromIncome(Income $income): self
    {
        return new static (
            startDate: $income->start_date,
            endDate: $income->end_date,
            onProbation: YesNo::tryFromNull($income->employment_on_probation)?->toBoolean(),
            employmentStatus: EmploymentJobStatus::whenFilled($income->employment_job_status),
            jobTitle: $income->job_title ?: ''
        );
    }
}
