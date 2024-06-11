<?php

declare(strict_types=1);

namespace App\Nodifi\Support\FinancialObjects;

use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use Exception;

class FinancialObjectException extends Exception
{
    const ASSET_ALREADY_EXISTS = 1;

    const INCOME_ALREADY_EXISTS = 2;

    const INVALID_KIND_MAPPING = 3;

    const DETACHED_ENTITY = 4;

    public static function assetAlreadyExists(?Asset $asset): self
    {
        return new static(
            sprintf(
                'An asset `%s` is already associated with this financial object. A financial object can only have one asset. Try removing it first.',
                $asset?->id,
            ),
            static::ASSET_ALREADY_EXISTS
        );
    }

    public static function incomeAlreadyExists(?Income $income): self
    {
        return new static(
            sprintf(
                'An income `%s` is already associated with this financial object. A financial object can only have one income. Try removing it first.',
                $income?->id
            ),
            static::INCOME_ALREADY_EXISTS
        );
    }

    public static function invalidKindMapping(string $description): self
    {
        return new static(
            sprintf(
                'Invalid mapping between financial object entities. %s',
                $description
            ),
            static::INVALID_KIND_MAPPING
        );
    }

    public static function detachedEntity(Asset|Income|Liability|Expense $entity, string $requiredClass): self
    {
        return new static(
            sprintf(
                'The %s `%s` cannot be added to the financial object as there is no way to attach it. Try adding a %s first.',
                strtolower(class_basename($entity::class)),
                $entity->getKey(),
                strtolower(class_basename($requiredClass))
            ),
            static::DETACHED_ENTITY
        );
    }
}
