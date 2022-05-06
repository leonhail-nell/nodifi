<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Business extends FlexibleDataTransferObject
{
    public ?string $industry;

    public ?int $numberOfEmployees;

    public string $ownPremises;

    public string $startDate;
}
