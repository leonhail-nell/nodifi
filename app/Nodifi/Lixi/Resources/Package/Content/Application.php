<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content;

use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Declarations;
use App\Nodifi\Lixi\Resources\Package\Content\Application\ExitStrategy;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Overview;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary;

class Application extends LixiDataTransferObject
{
    use UniquelyIdentified;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation[]|null */
    public ?array $accountVariation;

    /** @var \App\Nodifi\Lixi\Resources\Types\Address[]|null */
    public ?array $address;

    public ?BusinessChannel $businessChannel;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant[]|null */
    public ?array $companyApplicant;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials[]|null */
    public ?array $companyFinancials;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\ContributionFunds[]|null */
    public ?array $contributionFunds;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CustomerTransactionAnalysis[]|null */
    public ?array $customerTransactionAnalysis;

    public ?Declarations $declarations;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails[]|null */
    public ?array $depositAccountDetails;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\DetailedComment[]|null */
    public ?array $detailedComment;

    public ?ExitStrategy $exitStrategy;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Funder[]|null */
    public ?array $funder;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\GeneralSecurityAgreement[]|null */
    public ?array $generalSecurityAgreement;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Household[]|null */
    public ?array $household;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Insurance[]|null */
    public ?array $insurance;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Lease[]|null */
    public ?array $lease;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee[]|null */
    public ?array $lendingGuarantee;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability[]|null */
    public ?array $liability;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails[]|null */
    public ?array $loanDetails;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\MasterAgreement[]|null */
    public ?array $masterAgreement;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset[]|null */
    public ?array $nonRealEstateAsset;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\OtherExpense[]|null */
    public ?array $otherExpense;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\OtherIncome[]|null */
    public ?array $otherIncome;

    public ?Overview $overview;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant[]|null */
    public ?array $personApplicant;

    public ?YesNo $productionData;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage[]|null */
    public ?array $productPackage;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\ProductSet[]|null */
    public ?array $productSet;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset[]|null */
    public ?array $realEstateAsset;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany[]|null */
    public ?array $relatedCompany;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson[]|null */
    public ?array $relatedPerson;

    public ?SalesChannel $salesChannel;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Settlement[]|null */
    public ?array $settlement;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\SplitLoan[]|null */
    public ?array $splitLoan;

    public ?Summary $summary;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant[]|null */
    public ?array $trustApplicant;

    /** @var \App\Nodifi\Lixi\Resources\Types\VendorTaxInvoice[]|null */
    public ?array $vendorTaxInvoice;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'productionData' => YesNo::tryFrom(data_get($parameters, 'productionData')),
            'relatedPerson' => array_filter(data_get($parameters, 'relatedPerson') ?: []),
        ]));
    }
}
