<?php

declare(strict_types=1);

namespace App\Data\Groups;

use App\Models\Application\Group;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class GroupListData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $slug,
    ) {
    }

    public static function fromGroup(Group $group): self
    {
        return new static(
            $group->id,
            $group->name,
            $group->slug,
        );
    }
}
