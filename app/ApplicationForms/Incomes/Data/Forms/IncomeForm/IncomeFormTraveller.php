<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Data\Forms\IncomeForm;

use App\Models\Application\Income;
use App\Models\Application\Person;

final readonly class IncomeFormTraveller
{
    public function __construct(
        public Income $income,
        public IncomeFormData $data,
        public ?Person $person = null,
    ) {}

    public function refresh(): self
    {
        return new self(
            income: $this->income->refresh(),
            data: $this->data
        );
    }

    public function response(): IncomeFormData
    {
        return IncomeFormData::from($this->income->refresh());
    }
}
