<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\LoanType;

final readonly class SaveDefaultProductType
{
    public function __invoke(Application $application): Application
    {
        if (is_null($loan = $application->loan)) {
            return $application;
        }

        if (in_array($loan->product_type, ProductType::validForApplication($application))) {
            return $application;
        }

        $productType = ProductType::defaultForApplication($application);

        $loan->update([
            'product_type' => $productType,
            'loan_type' => $productType?->toLoanType()->value ?: LoanType::unknown()->value,
        ]);

        $this->resetPaymentTermIfInvalid($loan);

        return $application->load('loan');
    }

    private function resetPaymentTermIfInvalid(Loan $loan): self
    {
        if (is_null($loan->product_type) || is_null($loan->actual_payment_frequency)) {
            return $this;
        }

        if (! in_array(
            Frequency::tryFromNull($loan->actual_payment_frequency),
            $loan->product_type->supportedPaymentFrequencies(),
        )) {
            $loan->update([
                'actual_payment_frequency' => Frequency::monthly()->value,
                'actual_term_months' => null,
                'actual_term_payments' => null,
            ]);
        }

        return $this;
    }
}
