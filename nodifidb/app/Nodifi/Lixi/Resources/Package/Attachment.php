<?php

namespace App\Nodifi\Lixi\Resources\Package;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\YesNo;

class Attachment extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    /** @var \App\Nodifi\Lixi\Resources\Package\Attachment\Content[]|null */
    public ?array $content;

    public ?string $filename;

    public ?string $inlineAttachment;

    public ?string $mediaType;

    public ?YesNo $multipleDocumentsInAttachment;

    public ?string $URI;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'multipleDocumentsInAttachment' => YesNo::tryFrom(data_get($parameters, 'multipleDocumentsInAttachment')),
        ]));
    }
}
