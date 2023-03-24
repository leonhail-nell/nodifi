<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class IncomeSummary extends FlexibleDataTransferObject
{
    public string $totalIncome;

    public string $totalGrossIncomeFromGovernmentGrants;

    public string $totalGrossIncomeFromOtherRevenues;

    public string $totalGrossIncomFromDonationsAndBequests;

    public string $totalGrossIncomeFromGoodsOrServices;

    public string $totalGrossIncomeFromIncomeInvestments;

    public string $totalExpenses;

    public string $totalExpensesFromGrantAndDonationsInAustralia;

    public string $totalExpensesFromGrantsAndDonationsOutsideOfAustralia;

    public string $totalExpensesFromInterest;

    public string $totalExpensesOther;

    public string $totalExpensesFromEmployees;
}
