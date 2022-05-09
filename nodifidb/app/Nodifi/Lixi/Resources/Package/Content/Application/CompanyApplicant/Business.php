<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Business\ImportExport;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Business extends FlexibleDataTransferObject
{
    public ?string $industry;

    public ?int $numberOfEmployees;

    public string $ownPremises;

    public string $startDate;

    public ?string $australianBIC;

    public ?string $GICSCode;

    public ?string $industryCode;

    public ?string $mainBusinessActivity;

    public ?int $numberOfLocations;

    public ?string $tradingEntity;

    public ?ImportExport $importExport;
}
