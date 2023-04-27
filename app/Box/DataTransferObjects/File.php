<?php

namespace App\Box\DataTransferObjects;

use App\Nodifi\Concerns\Makeable;
use Spatie\DataTransferObject\DataTransferObject;

class File extends DataTransferObject
{
    use Makeable;

    public string $id;

    public string $name;
}
