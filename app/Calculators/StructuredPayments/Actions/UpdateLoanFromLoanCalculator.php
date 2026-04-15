<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Actions;

use App\ApplicationForms\Data\Models\UpdateLoanData;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use InvalidArgumentException;

class UpdateLoanFromLoanCalculator
{
    public function __construct(
        protected CalculateStructuredPayments $calculator,
        protected EnsureStructuredCalculatorExists $ensureCalculatorExists,
    ) {}

    public function __invoke(Loan $loan, AmortisationFormData $data): Loan
    {
        throw_if(
            is_null($loan->application),
            new InvalidArgumentException('Unable to update loan. No application linked.'),
        );

        return tap($loan, function (Loan $loan) use ($data) {
            $loan->update(UpdateLoanData::fromLoanCalculatorActuals(
                $input = $data->toInput(),
                $this->calculator->__invoke($input)
            )->toArray());

            /** @var Application */
            $application = $loan->application;

            $this->ensureCalculatorExists->__invoke($application, $data->toArray());
        })->refresh();
    }
}
