<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\BuilderType;
use App\Nodifi\Lixi\Enum\ConstructionType;
use App\Nodifi\Lixi\Enum\LandValueEstimateBasis;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\ConstructionDetails\BuilderLicence;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\ConstructionDetails\OwnerBuilderExperience;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\ConstructionDetails\QuantitySurveyor;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\ConstructionDetails\RelatedBuilder;
use App\Nodifi\Lixi\Resources\Types\Duration;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ConstructionDetails extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?string $x_Builder;

    /** @var float|int|null */
    public $buildPriceAmount;

    /** @var float|int|null */
    public $estimatedProjectProfit;

    /** @var float|int|null */
    public $initialAmount;

    /** @var float|int|null */
    public $landValue;

    /** @var float|int|null */
    public $outOfContractItemsCost;

    /** @var float|int|null */
    public $preSalesAmount;

    /** @var float|int|null */
    public $totalAmount;

    public ?BuilderLicence $builderLicence;

    public ?BuilderType $builderType;

    public ?ConstructionType $type;

    public ?DateTimeImmutable $estimatedCompletionDate;

    public ?Duration $estimatedConstructionTimeFrame;

    public ?LandValueEstimateBasis $landValueBasis;

    public ?OwnerBuilderExperience $ownerBuilderExperience;

    public ?QuantitySurveyor $quantitySurveyor;

    public ?RelatedBuilder $relatedBuilder;

    public ?YesNo $constructionCertificateApproved;

    public ?YesNo $constructionInsuranceHeld;

    public ?YesNo $constructionWorksCommenced;

    public ?YesNo $copyBuildersLicenceHeld;

    public ?YesNo $copyHomeOwnersWarrantyCertificateHeld;

    public ?YesNo $councilApprovalHeld;

    public ?YesNo $detailedCostingsHeld;

    public ?YesNo $fixedPriceContract;

    public ?YesNo $outOfContractItemsRequired;

    public ?YesNo $satisfactoryTOCValuationHeld;

    public ?YesNo $signedContract;

    public ?YesNo $tenPercentOfLendingAsCash;

    public ?string $constructionWorksCommencedDetails;

    public ?string $outOfContractItemsComment;

    public ?string $preSalesDetails;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\ConstructionDetails\ConstructionStage[]|null */
    public ?array $constructionStage;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'builderType' => BuilderType::tryFrom(data_get($parameters, 'builderType')),
            'constructionCertificateApproved' => YesNo::tryFrom(data_get($parameters, 'constructionCertificateApproved')),
            'constructionInsuranceHeld' => YesNo::tryFrom(data_get($parameters, 'constructionInsuranceHeld')),
            'constructionWorksCommenced' => YesNo::tryFrom(data_get($parameters, 'constructionWorksCommenced')),
            'copyBuildersLicenceHeld' => YesNo::tryFrom(data_get($parameters, 'copyBuildersLicenceHeld')),
            'copyHomeOwnersWarrantyCertificateHeld' => YesNo::tryFrom(data_get($parameters, 'copyHomeOwnersWarrantyCertificateHeld')),
            'councilApprovalHeld' => YesNo::tryFrom(data_get($parameters, 'councilApprovalHeld')),
            'detailedCostingsHeld' => YesNo::tryFrom(data_get($parameters, 'detailedCostingsHeld')),
            'estimatedCompletionDate' => $this->parseDate(data_get($parameters, 'estimatedCompletionDate')),
            'fixedPriceContract' => YesNo::tryFrom(data_get($parameters, 'fixedPriceContract')),
            'landValueBasis' => LandValueEstimateBasis::tryFrom(data_get($parameters, 'landValueBasis')),
            'outOfContractItemsRequired' => YesNo::tryFrom(data_get($parameters, 'outOfContractItemsRequired')),
            'satisfactoryTOCValuationHeld' => YesNo::tryFrom(data_get($parameters, 'satisfactoryTOCValuationHeld')),
            'signedContract' => YesNo::tryFrom(data_get($parameters, 'signedContract')),
            'tenPercentOfLendingAsCash' => YesNo::tryFrom(data_get($parameters, 'tenPercentOfLendingAsCash')),
            'type' => ConstructionType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
