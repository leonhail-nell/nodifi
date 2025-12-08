<?php

declare(strict_types=1);

namespace App\Nodifi\Support\PartTree\Enums;

enum CyclicDependencyStrategy
{
    case Fail;

    case Stop;

    case Continue;
}
