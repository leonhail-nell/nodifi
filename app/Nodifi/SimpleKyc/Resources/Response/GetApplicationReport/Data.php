<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationReport;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Data extends FlexibleDataTransferObject
{
    public string $report;

    public string $file;
}
