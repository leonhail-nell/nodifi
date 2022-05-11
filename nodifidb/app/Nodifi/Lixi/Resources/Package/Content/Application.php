<?php

namespace App\Nodifi\Lixi\Resources\Package\Content;

use App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Declarations;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Overview;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Application extends FlexibleDataTransferObject
{
    public ?string $uniqueID;

    public string $productionData;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Address[] */
    public ?array $address;

    public ?BusinessChannel $businessChannel;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials[]|null */
    public ?array $companyFinancials;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CustomerTransactionAnalysis[]|null */
    public ?array $customerTransactionAnalysis;

    public ?Declarations $declarations;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails[]|null */
    public ?array $depositAccountDetails;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Household[]|null */
    public ?array $household;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability[]|null */
    public ?array $liability;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset[] */
    public ?array $nonRealEstateAsset;

    public ?Overview $overview;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\OtherIncome[]|null */
    public ?array $otherIncome;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant[]|null */
    public ?array $personApplicant;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant[]|null */
    public ?array $companyApplicant;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee[]|null */
    public ?array $lendingGuarantee;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails[] */
    public array $loanDetails;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\MasterAgreement[]|null */
    public ?array $masterAgreement;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset[]|null */
    public $realEstateAsset;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany[]|null */
    public ?array $relatedCompany;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson[]|null */
    public ?array $relatedPerson;

    public ?SalesChannel $salesChannel;

    public ?Summary $summary;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant[]|null */
    public ?array $trustApplicant;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\VendorTaxInvoice[]|null */
    public ?array $vendorTaxInvoice;
}
