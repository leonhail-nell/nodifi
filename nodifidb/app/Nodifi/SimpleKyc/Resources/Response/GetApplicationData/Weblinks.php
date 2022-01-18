<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class Weblinks extends DataTransferObject
{
    public string $tree;

    public string $report;
}
