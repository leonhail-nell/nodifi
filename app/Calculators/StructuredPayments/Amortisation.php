<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments;

use App\Calculators\StructuredPayments\Actions\CalculateStructuredPayments;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Calculators\StructuredPayments\Data\Output;

class Amortisation
{
    public function __construct(
        protected CalculateStructuredPayments $calculateStructuredPayments,
    ) {}

    public function __invoke(AmortisationFormData $input): Output
    {
        return $this->calculateStructuredPayments->__invoke(
            $input->toInput()
        );
    }
}
