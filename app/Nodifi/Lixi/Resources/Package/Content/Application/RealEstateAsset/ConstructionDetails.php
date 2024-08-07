<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\BuilderType;
use App\Nodifi\Lixi\Enum\ConstructionType;
use App\Nodifi\Lixi\Enum\LandValueEstimateBasis;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\ConstructionDetails\BuilderLicence;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\ConstructionDetails\OwnerBuilderExperience;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\ConstructionDetails\QuantitySurveyor;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\ConstructionDetails\RelatedBuilder;
use App\Nodifi\Lixi\Resources\Types\Duration;
use Carbon\CarbonInterface;

class ConstructionDetails extends LixiDataTransferObject
{
    use ParsesDates;

    public ?BuilderLicence $builderLicence;

    public ?BuilderType $builderType;

    /** @var float|int|null */
    public $buildPriceAmount;

    public ?YesNo $constructionCertificateApproved;

    public ?YesNo $constructionInsuranceHeld;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\ConstructionDetails\ConstructionStage[]|null */
    public ?array $constructionStage;

    public ?YesNo $constructionWorksCommenced;

    public ?string $constructionWorksCommencedDetails;

    public ?YesNo $copyBuildersLicenceHeld;

    public ?YesNo $copyHomeOwnersWarrantyCertificateHeld;

    public ?YesNo $councilApprovalHeld;

    public ?YesNo $detailedCostingsHeld;

    public ?CarbonInterface $estimatedCompletionDate;

    public ?Duration $estimatedConstructionTimeFrame;

    /** @var float|int|null */
    public $estimatedProjectProfit;

    public ?YesNo $fixedPriceContract;

    /** @var float|int|null */
    public $initialAmount;

    /** @var float|int|null */
    public $landValue;

    public ?LandValueEstimateBasis $landValueBasis;

    public ?string $outOfContractItemsComment;

    /** @var float|int|null */
    public $outOfContractItemsCost;

    public ?YesNo $outOfContractItemsRequired;

    public ?OwnerBuilderExperience $ownerBuilderExperience;

    /** @var float|int|null */
    public $preSalesAmount;

    public ?string $preSalesDetails;

    public ?QuantitySurveyor $quantitySurveyor;

    public ?RelatedBuilder $relatedBuilder;

    public ?YesNo $satisfactoryTOCValuationHeld;

    public ?YesNo $signedContract;

    public ?YesNo $tenPercentOfLendingAsCash;

    /** @var float|int|null */
    public $totalAmount;

    public ?ConstructionType $type;

    public ?string $x_Builder;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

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

    public function references(): array
    {
        return [
            'x_Builder',
        ];
    }
}
