<?php

namespace App\Nodifi\Lixi\Resources\Package\Content;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Application extends FlexibleDataTransferObject
{
    public ?string $uniqueID;

    public string $productionData;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Address[] */
    public array $address;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Household[]|null */
    public $household;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability[]|null */
    public $liability;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset[] */
    public $nonRealEstateAsset;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\OtherIncome[]|null */
    public $otherIncome;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant[]|null */
    public $personApplicant;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant[]|null */
    public $companyApplicant;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee[]|null */
    public $lendingGuarantee;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails[] */
    public array $loanDetails;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\MasterAgreement[] */
    public array $masterAgreement;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset[]|null */
    public $realEstateAsset;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany[] */
    public array $relatedCompany;
}
