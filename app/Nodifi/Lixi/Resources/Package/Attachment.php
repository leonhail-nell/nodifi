<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class Attachment extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var \App\Nodifi\Lixi\Resources\Package\Attachment\Content[]|null */
    public ?array $content;

    public ?CarbonInterface $dateGenerated;

    public ?CarbonInterface $dateReceived;

    public ?string $documentManagementSystem;

    public ?string $filename;

    public ?string $inlineAttachment;

    public ?string $mediaType;

    public ?YesNo $multipleDocumentsInAttachment;

    public ?string $source;

    public ?string $URI;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'dateGenerated' => $this->parseDate(data_get($parameters, 'dateGenerated')),
            'dateReceived' => $this->parseDate(data_get($parameters, 'dateReceived')),
            'multipleDocumentsInAttachment' => YesNo::tryFrom(data_get($parameters, 'multipleDocumentsInAttachment')),
        ]));
    }
}
