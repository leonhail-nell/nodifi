<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\DataTransferObjects;

use App\Lenders\Integrations\Plenti\DataTransferObjects\Loan\Secured;
use App\Lenders\Integrations\Plenti\DataTransferObjects\Loan\Unsecured;
use App\Lenders\Integrations\Plenti\Requests\PlentiSubmitApplicationRequest;
use App\Models\Application\Loan as LoanModel;
use App\Models\Application\Purchase;
use Illuminate\Validation\Rule;

abstract class Loan extends PlentiSubmitApplicationRequest
{
    public static function fromModel(LoanModel $loan, ?Purchase $purchase): Loan
    {
        if ($loan->isSecured()) {
            return Secured::fromModel($loan, $purchase);
        }

        return Unsecured::fromModel($loan, $purchase);
    }

    protected static function rules(): array
    {
        return [
            'term' => [
                Rule::in([
                    6,
                    9,
                    12,
                    18,
                    24,
                    36,
                    48,
                    60,
                ]),
            ],
        ];
    }
}
