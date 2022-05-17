<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\ConstructionDetails;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class OwnerBuilderExperience extends FlexibleDataTransferObject
{
    public ?YesNo $completedSimilarProjectInLast2Years;

    public ?YesNo $minimalExperience;

    public ?YesNo $worksInBuildingIndustry;

    public ?string $otherExperience;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'completedSimilarProjectInLast2Years' => YesNo::tryFrom(data_get($parameters, 'completedSimilarProjectInLast2Years')),
            'minimalExperience' => YesNo::tryFrom(data_get($parameters, 'minimalExperience')),
            'worksInBuildingIndustry' => YesNo::tryFrom(data_get($parameters, 'worksInBuildingIndustry')),
        ]));
    }
}
