<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Overview;

use App\Nodifi\Lixi\Resources\Package\Content\Application\Overview\BranchDomicile\Contact;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BranchDomicile extends FlexibleDataTransferObject
{
    public ?string $BSB;

    public ?Contact $contact;

    public ?string $internalName;

    public ?string $internalNumber;
}
