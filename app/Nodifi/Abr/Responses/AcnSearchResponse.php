<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Responses;

class AcnSearchResponse extends BusinessEntityResponse
{
    protected static function entity(): string
    {
        return 'businessEntity201408';
    }
}
