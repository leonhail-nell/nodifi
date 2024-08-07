<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Enum\YesNoIntent;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Business\ConcentrationRisk;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Business\Diversification;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Business\ImportExport;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Business\PropertyInvestment;
use Carbon\CarbonInterface;

class Business extends LixiDataTransferObject
{
    use ParsesDates;

    public ?string $australianBIC;

    public ?ConcentrationRisk $concentrationRisk;

    public ?string $customIndustryCode;

    public ?Diversification $diversification;

    public ?string $franchiseDetails;

    public ?string $GICSCode;

    public ?ImportExport $importExport;

    public ?string $industry;

    public ?string $industryCode;

    public ?YesNoIntent $isAFranchise;

    public ?string $mainBusinessActivity;

    public ?int $numberOfEmployees;

    public ?int $numberOfLocations;

    public ?YesNo $ownPremises;

    public ?string $principalTradingAddressLeaseAgreementDetails;

    public ?YesNo $principalTradingAddressLeased;

    public ?PropertyInvestment $propertyInvestment;

    public ?CarbonInterface $startDate;

    public ?YesNo $tradingEntity;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'isAFranchise' => YesNoIntent::tryFrom(data_get($parameters, 'isAFranchise')),
            'ownPremises' => YesNo::tryFrom(data_get($parameters, 'ownPremises')),
            'principalTradingAddressLeased' => YesNo::tryFrom(data_get($parameters, 'principalTradingAddressLeased')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
            'tradingEntity' => YesNo::tryFrom(data_get($parameters, 'tradingEntity')),
        ]));
    }
}
