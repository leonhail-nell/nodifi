<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\People\Requests\UpdatePersonRequest;
use App\Data\Data;
use Spatie\LaravelData\Optional;

class UpdateIncomeData extends Data
{
    public function __construct(
        public Optional|string|null $kind_id,
        public Optional|string|null $start_date,
        public Optional|string|null $employment_job_status,
    ) {
    }

    public static function fromUpdatePersonRequest(UpdatePersonRequest $request): self
    {
        return new static(
            kind_id: $request->optional('personalDetails.employmentType'),
            start_date: $request->optional('personalDetails.employmentStartDate'),
            employment_job_status: $request->optional('personalDetails.employmentJobStatus')
        );
    }
}
