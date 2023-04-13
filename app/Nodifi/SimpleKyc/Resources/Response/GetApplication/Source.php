<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\DataTransferObject;

class Source extends DataTransferObject
{
    public string $source;

    public string $type;

    public string $author;

    public string $path;
}
