<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AdditionalInformation extends FlexibleDataTransferObject
{
    public int $courtActions;

    public int $enquiries;

    public int $collections;

    public int $directors;

    public int $directorCourtActions;

    public int $directorFailedBusiness;

    public int $tradeReferences;
}
