<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Overview;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Overview\BranchDomicile\Contact;

class BranchDomicile extends LixiDataTransferObject
{
    public ?string $BSB;

    public ?Contact $contact;

    public ?string $internalName;

    public ?string $internalNumber;
}
