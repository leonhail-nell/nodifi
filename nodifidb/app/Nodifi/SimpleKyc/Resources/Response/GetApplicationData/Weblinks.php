<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Weblinks extends FlexibleDataTransferObject
{
    public string $tree;

    public string $report;
}
