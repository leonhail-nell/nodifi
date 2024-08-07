<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content;
use App\Nodifi\Lixi\Resources\Package\Instructions;
use App\Nodifi\Lixi\Resources\Package\Publisher;
use App\Nodifi\Lixi\Resources\Package\SchemaVersion;
use App\Nodifi\Lixi\Resources\Package\TransformMetadata;

class Package extends LixiDataTransferObject
{
    use UniquelyIdentified;

    /** @var \App\Nodifi\Lixi\Resources\Package\Attachment[]|null */
    public ?array $attachment;

    public Content $content;

    public ?Instructions $instructions;

    public ?YesNo $productionData;

    public ?Publisher $publisher;

    /** @var \App\Nodifi\Lixi\Resources\Package\Recipient[]|null */
    public ?array $recipient;

    public ?SchemaVersion $schemaVersion;

    public ?TransformMetadata $transformMetadata;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'productionData' => YesNo::tryFrom(data_get($parameters, 'productionData')),
        ]));
    }
}
