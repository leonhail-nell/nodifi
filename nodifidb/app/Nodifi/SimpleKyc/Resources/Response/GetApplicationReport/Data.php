<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationReport;

use Spatie\DataTransferObject\DataTransferObject;

class Data extends DataTransferObject
{
    public string $report;

    public string $file;
}
