<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Resources\Package\Content;
use App\Nodifi\Lixi\Resources\Package\Instructions;
use App\Nodifi\Lixi\Resources\Package\Publisher;
use App\Nodifi\Lixi\Resources\Package\SchemaVersion;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Package extends FlexibleDataTransferObject
{
    public Polar $productionData;

    /** @var \App\Nodifi\Lixi\Resources\Package\Attachment[]|null */
    public ?array $attachment;

    public Content $content;

    public Instructions $instructions;

    public Publisher $publisher;

    /** @var \App\Nodifi\Lixi\Resources\Package\Recipient[] */
    public $recipient;

    public SchemaVersion $schemaVersion;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'productionData' => Polar::tryFrom(data_get($parameters, 'productionData')),
        ]));
    }
}
