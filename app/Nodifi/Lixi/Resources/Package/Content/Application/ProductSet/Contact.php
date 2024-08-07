<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\ProductSet;

use App\Nodifi\Lixi\LixiDataTransferObject;

class Contact extends LixiDataTransferObject
{
    public ?string $x_MailingAddress;

    public function references(): array
    {
        return [
            'x_MailingAddress',
        ];
    }
}
