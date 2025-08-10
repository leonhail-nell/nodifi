<?php

declare(strict_types=1);

namespace App\Insights\Protocol\Data;

use App\Insights\Protocol\Type;

final readonly class MessageFinish extends Part
{
    public function __construct()
    {
        parent::__construct(Type::MessageFinish);
    }
}
