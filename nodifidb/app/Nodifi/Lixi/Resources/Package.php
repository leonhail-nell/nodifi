<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Lixi\Resources\Package\Content;
use App\Nodifi\Lixi\Resources\Package\Instructions;
use App\Nodifi\Lixi\Resources\Package\Publisher;
use App\Nodifi\Lixi\Resources\Package\SchemaVersion;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Package extends FlexibleDataTransferObject
{
    public string $productionData;

    /** @var \App\Nodifi\Lixi\Resources\Package\Attachment[]|null */
    public ?array $attachment;

    public Content $content;

    public Instructions $instructions;

    public Publisher $publisher;

    /** @var \App\Nodifi\Lixi\Resources\Package\Recipient[] */
    public $recipient;

    public SchemaVersion $schemaVersion;
}
