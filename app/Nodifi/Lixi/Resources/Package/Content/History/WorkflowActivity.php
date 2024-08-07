<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\History;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class WorkflowActivity extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\History\WorkflowActivity\Attachment[]|null */
    public ?array $attachment;

    public ?CarbonInterface $endDateTime;

    public ?string $initiatedByName;

    public ?CarbonInterface $startDateTime;

    public ?string $status;

    public ?string $task;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'endDateTime' => $this->parseDate(data_get($parameters, 'endDateTime')),
            'startDateTime' => $this->parseDate(data_get($parameters, 'startDateTime')),
        ]));
    }
}
