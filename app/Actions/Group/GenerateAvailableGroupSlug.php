<?php

declare(strict_types=1);

namespace App\Actions\Group;

use App\Models\Application\Group;
use App\Models\Application\PlatformDomain;
use RuntimeException;

class GenerateAvailableGroupSlug
{
    public const SLUG_GENERATION_ATTEMPTS = 20;

    public function __invoke(
        ?string $groupId,
        string $desiredSlug,
    ): string {
        return retry(
            times: self::SLUG_GENERATION_ATTEMPTS,
            callback: fn ($iteration) => ! $this->slugExists($groupId, $newSlug = $desiredSlug.($iteration - 1 > 0 ? '-'.$iteration - 1 : ''))
                ? $newSlug
                : throw new RuntimeException("Can't generate group slug `{$desiredSlug}` as too many iterations of this slug already exist.")
        );
    }

    private function slugExists(
        ?string $groupId,
        string $desiredSlug,
    ): bool {
        // A group slug must also be available as a platform domain if we
        // are to create introducer and customer portals for it.
        return $this->groupSlugExists($groupId, $desiredSlug) || $this->platformDomainExists($groupId, $desiredSlug);
    }

    private function platformDomainExists(
        ?string $groupId,
        string $desiredSlug,
    ): bool {
        return PlatformDomain::query()
            ->whereLike('domain', "{$desiredSlug}.%")
            ->when($groupId, fn ($query) => $query->whereNot('group_id', $groupId))
            ->exists();
    }

    private function groupSlugExists(
        ?string $groupId,
        string $desiredSlug,
    ): bool {
        return Group::query()
            ->where('slug', $desiredSlug)
            ->when($groupId, fn ($query) => $query->whereNot('id', $groupId))
            ->exists();
    }
}
