<?php

declare(strict_types=1);

namespace App\Webhooks\Data;

use App\Data\Data;
use App\Webhooks\Enums\WebhookEventType;
use App\Webhooks\Enums\WebhookResource;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;

#[MapName(SnakeCaseMapper::class)]
abstract class WebhookData extends Data
{
    protected function __construct(
        public string $id,
        public WebhookResource $resource,
        public WebhookEventType $type,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public CarbonInterface $createdAt,
        public array $data,
    ) {}
}
