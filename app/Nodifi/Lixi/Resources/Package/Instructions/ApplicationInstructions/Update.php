<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Instructions\ApplicationInstructions;

use App\Nodifi\Lixi\Resources\Package\Instructions\ApplicationInstructions\Update\Event;
use App\Nodifi\Lixi\Resources\Package\Instructions\ApplicationInstructions\Update\Status;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Update extends FlexibleDataTransferObject
{
    public ?Event $event;

    public ?Status $status;
}
