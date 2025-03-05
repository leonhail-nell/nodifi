<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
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

        return $application->load('loan');
    }
}
