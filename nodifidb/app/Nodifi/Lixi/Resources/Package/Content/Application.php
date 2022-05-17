<?php

namespace App\Nodifi\Lixi\Resources\Package\Content;

use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Declarations;
use App\Nodifi\Lixi\Resources\Package\Content\Application\ExitStrategy;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Funder;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Overview;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Application extends FlexibleDataTransferObject
{
    use UniquelyIdentified;

    public ?BusinessChannel $businessChannel;

    public ?Declarations $declarations;

    public ?ExitStrategy $exitStrategy;

    public ?Funder $funder;

    public ?Overview $overview;

    public ?SalesChannel $salesChannel;

    public ?Summary $summary;

    public ?YesNo $productionData;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation[]|null */
    public ?array $accountVariation;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant[]|null */
    public ?array $companyApplicant;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials[]|null */
    public ?array $companyFinancials;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\ContributionFunds[]|null */
    public ?array $contributionFunds;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CustomerTransactionAnalysis[]|null */
    public ?array $customerTransactionAnalysis;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails[]|null */
    public ?array $depositAccountDetails;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\DetailedComment[]|null */
    public ?array $detailedComment;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Household[]|null */
    public ?array $household;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Insurance[]|null */
    public ?array $insurance;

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

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant[]|null */
    public ?array $personApplicant;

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

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Settlement[]|null */
    public ?array $settlement;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\SplitLoan[]|null */
    public ?array $splitLoan;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant[]|null */
    public ?array $trustApplicant;

    /** @var \App\Nodifi\Lixi\Resources\Types\Address[]|null */
    public ?array $address;

    /** @var \App\Nodifi\Lixi\Resources\Types\VendorTaxInvoice[]|null */
    public ?array $vendorTaxInvoice;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'productionData' => YesNo::tryFrom(data_get($parameters, 'productionData')),
        ]));
    }
}
