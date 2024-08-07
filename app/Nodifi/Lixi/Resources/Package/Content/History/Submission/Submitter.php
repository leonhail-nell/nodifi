<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\History\Submission;

use App\Nodifi\Lixi\LixiDataTransferObject;

class Submitter extends LixiDataTransferObject
{
    public ?string $department;

    public ?string $name;

    public ?string $userID;
}
