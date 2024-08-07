<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\ConstructionDetails;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class OwnerBuilderExperience extends LixiDataTransferObject
{
    public ?YesNo $completedSimilarProjectInLast2Years;

    public ?YesNo $minimalExperience;

    public ?string $otherExperience;

    public ?YesNo $worksInBuildingIndustry;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'completedSimilarProjectInLast2Years' => YesNo::tryFrom(data_get($parameters, 'completedSimilarProjectInLast2Years')),
            'minimalExperience' => YesNo::tryFrom(data_get($parameters, 'minimalExperience')),
            'worksInBuildingIndustry' => YesNo::tryFrom(data_get($parameters, 'worksInBuildingIndustry')),
        ]));
    }
}
