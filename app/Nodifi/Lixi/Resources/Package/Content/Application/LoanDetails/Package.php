<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Package extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $category;

    public ?string $code;

    public ?string $memberID;

    public ?string $name;

    public ?string $optionCode;

    public ?string $organisation;
}
