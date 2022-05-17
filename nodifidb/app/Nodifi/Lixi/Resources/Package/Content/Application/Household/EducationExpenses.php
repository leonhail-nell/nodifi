<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Household;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class EducationExpenses extends FlexibleDataTransferObject
{
    public ?int $numberOfAdultsInFullTimeStudy;

    public ?int $numberOfAdultsInPartTimeStudy;

    public ?int $numberOfChildrenInPrivateSchool;

    public ?int $numberOfChildrenInPublicSchool;
}
