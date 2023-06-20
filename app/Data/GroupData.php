<?php

declare(strict_types=1);

namespace App\Data;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class GroupData extends Data
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $slug,
        #[MapInputName('group_type')]
        public readonly ?string $groupType,
        #[MapInputName('can_own_applications')]
        public readonly string $canOwnApplications,
        #[MapInputName('parent_id')]
        public readonly ?string $parentId,
        #[MapInputName('organisation_id')]
        public readonly ?string $organisationId,
    ) {
    }
}
