<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Director extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $x_Director;

    public ?string $appointmentDate;
}
