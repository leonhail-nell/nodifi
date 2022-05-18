<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Overview;

use App\Nodifi\Lixi\Resources\Package\Content\Application\Overview\BranchSign\Contact;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BranchSign extends FlexibleDataTransferObject
{
    public ?string $BSB;

    public ?Contact $contact;

    public ?string $internalName;

    public ?string $internalNumber;
}
