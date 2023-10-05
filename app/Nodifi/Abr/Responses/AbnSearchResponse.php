<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Responses;

class AbnSearchResponse extends BusinessEntityResponse
{
    protected static function entity(): string
    {
        return 'businessEntity202001';
    }
}
