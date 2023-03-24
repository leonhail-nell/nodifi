<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class GetApplicationData extends FlexibleDataTransferObject
{
    public ReportDetails $reportDetails;

    public BusinessOverview $businessOverview;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\ReportSummary[] */
    public array $reportSummary;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\Name[] */
    public array $formerNames;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\Name[] */
    public array $businessNames;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\Name[] */
    public array $tradingNames;

    public AbrHistoricalDetails $abrHistoricalDetails;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\InterestedPerson[] */
    public array $interestedPersons;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\NonBeneficialOwnership[] */
    public array $nonBeneficialOwnership;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\NonBeneficialOwnership[] */
    public array $unidentified;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\IntermediateBeneficialOwnership[] */
    public array $intermediateBeneficialOwnership;

    public UltimateOwnership $ultimateOwnership;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\EntityDetail[] */
    public array $entitiesDetail;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\FlagToInvestigate[] */
    public array $flagsToInvestigate;

    public Weblinks $weblinks;

    public SettingsApplied $settingsApplied;
}
