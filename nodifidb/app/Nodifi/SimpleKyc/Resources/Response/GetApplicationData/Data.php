<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class Data extends DataTransferObject
{
    public ReportDetails $reportDetails;

    public BusinessOverview $businessOverview;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\ReportSummary[] */
    public array $reportSummary;

    public $formerNames;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\BusinessNames[] */
    public array $businessNames;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\TradingNames[] */
    public array $tradingNames;

    public AbrHistoricalDetails $abrHistoricalDetails;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\InterestedPersons[] */
    public array $interestedPersons;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\NonBeneficialOwnership[] */
    public array $nonBeneficialOwnership;

    public $unidentified;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\IntermediateBeneficialOwnership[] */
    public array $intermediateBeneficialOwnership;

    public UltimateOwnership $ultimateOwnership;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\FlagsToInvestigate[] */
    public array $flagsToInvestigate;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\EntitiesDetail[] */
    public array $entitiesDetail;

    public $googleSearchScreenshots;

    public $googleNewsScreenshots;

    public Weblinks $weblinks;

    public SettingsApplied $settingsApplied;
}
