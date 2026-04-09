<?php

declare(strict_types=1);

namespace App\Crm\Enums;

use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Models\Model;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use InvalidArgumentException;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum EntityType: string
{
    case Individual = 'Individual';

    case Organisation = 'Organisation';

    public static function fromModel(Model $model): self
    {
        return match (true) {
            $model instanceof Organisation => self::Organisation,
            $model instanceof Individual => self::Individual,
            default => throw new InvalidArgumentException(vsprintf('Model `%s` `%s` must be an individual or an organisation.', [
                $model::class,
                (string) $model->getKey(),
            ])),
        };
    }

    /**
     * @return class-string<\App\Models\Crm\Organisation|\App\Models\Crm\Individual>
     */
    public function toClass(): string
    {
        return match ($this) {
            self::Organisation => Organisation::class,
            self::Individual => Individual::class,
        };
    }

    public function isOrganisation(): bool
    {
        return $this === self::Organisation;
    }
}
