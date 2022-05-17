<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Enum\YesNoIntent;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Business\ConcentrationRisk;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Business\Diversification;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Business\ImportExport;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Business\PropertyInvestment;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Business extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?ConcentrationRisk $concentrationRisk;

    public ?DateTimeImmutable $startDate;

    public ?Diversification $diversification;

    public ?ImportExport $importExport;

    public ?PropertyInvestment $propertyInvestment;

    public ?YesNo $ownPremises;

    public ?YesNo $principalTradingAddressLeased;

    public ?YesNo $tradingEntity;

    public ?YesNoIntent $isAFranchise;

    public ?int $numberOfEmployees;

    public ?int $numberOfLocations;

    public ?string $GICSCode;

    public ?string $australianBIC;

    public ?string $customIndustryCode;

    public ?string $franchiseDetails;

    public ?string $industry;

    public ?string $industryCode;

    public ?string $mainBusinessActivity;

    public ?string $principalTradingAddressLeaseAgreementDetails;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'isAFranchise' => YesNoIntent::tryFrom(data_get($parameters, 'isAFranchise')),
            'ownPremises' => YesNo::tryFrom(data_get($parameters, 'ownPremises')),
            'principalTradingAddressLeased' => YesNo::tryFrom(data_get($parameters, 'principalTradingAddressLeased')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
            'tradingEntity' => YesNo::tryFrom(data_get($parameters, 'tradingEntity')),
        ]));
    }
}
