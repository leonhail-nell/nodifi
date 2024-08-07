<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Household;

use App\Nodifi\Lixi\LixiDataTransferObject;

class EducationExpenses extends LixiDataTransferObject
{
    public ?int $numberOfAdultsInFullTimeStudy;

    public ?int $numberOfAdultsInPartTimeStudy;

    public ?int $numberOfChildrenInPrivateSchool;

    public ?int $numberOfChildrenInPublicSchool;
}
