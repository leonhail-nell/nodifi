<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content;
use App\Nodifi\Lixi\Resources\Package\Instructions;
use App\Nodifi\Lixi\Resources\Package\Publisher;
use App\Nodifi\Lixi\Resources\Package\SchemaVersion;
use App\Nodifi\Lixi\Resources\Package\TransformMetadata;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Package extends FlexibleDataTransferObject
{
    use UniquelyIdentified;

    public ?Content $content;

    public ?Instructions $instructions;

    public ?Publisher $publisher;

    public ?SchemaVersion $schemaVersion;

    public ?TransformMetadata $transformMetadata;

    public ?YesNo $productionData;

    /** @var \App\Nodifi\Lixi\Resources\Package\Attachment[]|null */
    public ?array $attachment;

    /** @var \App\Nodifi\Lixi\Resources\Package\Recipient[]|null */
    public ?array $recipient;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'productionData' => YesNo::tryFrom(data_get($parameters, 'productionData')),
        ]));
    }
}
