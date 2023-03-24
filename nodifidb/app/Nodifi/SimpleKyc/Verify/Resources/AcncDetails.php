<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AcncDetails extends FlexibleDataTransferObject
{
    public CharityDetails $charityDetails;

    public CharityTaxConcessionStatus $charityTaxConcessionStatus;

    public string $whoTheCharityHelps;

    public string $alsoKnownAs;

    public string $summaryOfActivities;

    public string $states;

    public string $charitySize;

    public string $countries;

    public string $lastReported;

    public string $nextReportDue;

    public string $financialYearEnd;

    public CharityLeaders $charityLeaders;

    public CharityHistory $charityHistory;

    public FinancialOverview $financialOverview;
}
