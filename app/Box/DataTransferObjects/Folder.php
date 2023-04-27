<?php

namespace App\Box\DataTransferObjects;

use App\Nodifi\Concerns\Makeable;
use Spatie\DataTransferObject\DataTransferObject;

class Folder extends DataTransferObject
{
    use Makeable;

    public int $id;

    public string $name;
}
