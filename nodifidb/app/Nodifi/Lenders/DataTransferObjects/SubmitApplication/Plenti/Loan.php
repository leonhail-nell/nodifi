<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti;

use App\Models\Application\Loan as LoanModel;
use App\Models\Application\Purchase;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti\Loan\Secured;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti\Loan\Unsecured;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\PlentiSubmitApplicationRequest;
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
