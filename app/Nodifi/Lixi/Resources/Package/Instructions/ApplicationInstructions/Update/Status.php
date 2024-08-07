<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Instructions\ApplicationInstructions\Update;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\StatusNameApplicationInstructions;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Status extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?CarbonInterface $dateTime;

    public ?string $details;

    public ?StatusNameApplicationInstructions $name;

    /** @var \App\Nodifi\Lixi\Resources\Package\Instructions\ApplicationInstructions\Update\Status\Condition[]|null */
    public ?array $condition;

    /** @var \App\Nodifi\Lixi\Resources\Package\Instructions\ApplicationInstructions\Update\Status\Declined[]|null */
    public ?array $declined;

    /** @var \App\Nodifi\Lixi\Resources\Package\Instructions\ApplicationInstructions\Update\Status\PreApproved[]|null */
    public ?array $preApproved;
}
