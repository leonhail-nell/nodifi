<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content;

use App\Nodifi\Lixi\LixiDataTransferObject;

class History extends LixiDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Package\Content\History\Status[]|null */
    public ?array $status;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\History\Submission[]|null */
    public ?array $submission;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\History\WorkflowActivity[]|null */
    public ?array $workflowActivity;
}
