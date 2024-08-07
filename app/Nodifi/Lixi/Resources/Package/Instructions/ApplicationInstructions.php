<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Instructions;

use App\Nodifi\Lixi\Resources\Package\Instructions\ApplicationInstructions\Submit;
use App\Nodifi\Lixi\Resources\Package\Instructions\ApplicationInstructions\Update;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ApplicationInstructions extends FlexibleDataTransferObject
{
    public ?Submit $submit;

    public ?Update $update;
}
