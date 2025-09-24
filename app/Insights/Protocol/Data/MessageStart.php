<?php

declare(strict_types=1);

namespace App\Insights\Protocol\Data;

use App\Insights\Data\Responses\InteractionMessageMetadataData;
use App\Insights\Protocol\Type;

final readonly class MessageStart extends Part
{
    public function __construct(
        public string $messageId,
        public ?InteractionMessageMetadataData $messageMetadata = null,
    ) {
        parent::__construct(Type::MessageStart);
    }
}
