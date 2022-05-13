<?php

namespace App\Nodifi\Lixi\Resources\Package\Instructions\AccountCreationInstructions;

use App\Nodifi\Lixi\Resources\Package\Instructions\AccountCreationInstructions\Update\Event;
use App\Nodifi\Lixi\Resources\Package\Instructions\AccountCreationInstructions\Update\Status;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Update extends FlexibleDataTransferObject
{
    public ?Event $event;

    public ?Status $status;
}
