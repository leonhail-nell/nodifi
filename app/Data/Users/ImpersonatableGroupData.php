<?php

declare(strict_types=1);

namespace App\Data\Users;

use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ImpersonatableGroupData extends Data
{
    public function __construct(
        public ?string $groupId,
        public string $groupName,
        #[DataCollectionOf(ImpersonatableUserData::class)]
        public DataCollection $users,
    ) {}
}
