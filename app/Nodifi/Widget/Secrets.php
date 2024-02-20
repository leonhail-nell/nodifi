<?php

declare(strict_types=1);

namespace App\Nodifi\Widget;

use App\Actions\MapIdToSnowflake;
use App\Data\Groups\GroupWidgetData;
use App\Models\Application\Group;
use App\Nodifi\Concerns\Makeable;
use App\Tenant;
use App\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use RuntimeException;

final class Secrets
{
    use Makeable;

    private ?Tenant $tenant = null;

    private ?Group $group = null;

    private ?User $user = null;

    public function __construct(
        private string $tenantId,
        private int $groupId,
        private int $userId,
    ) {
    }

    public static function fromEncrypted(string $encrypted): self
    {
        $parts = Str::of(Crypt::decryptString($encrypted))->explode('.');

        abort_unless($parts->count() === 3, Response::HTTP_BAD_REQUEST, 'Invalid widget secret.');

        return new self(
            $parts->get(0),
            intval($parts->get(1)),
            intval($parts->get(2))
        );
    }

    public function toEncrypted(): string
    {
        return Crypt::encryptString(
            implode('.', [
                $this->tenantId,
                $this->groupId,
                $this->userId,
            ])
        );
    }

    public function tenant(): Tenant
    {
        return $this->tenant ?: tap(
            Tenant::findOrFail($this->tenantId),
            fn ($tenant) => $this->tenant = $tenant
        );
    }

    public function user(): User
    {
        throw_unless(tenant(), new RuntimeException(
            'User in widget secrets is accessed before tenant initialization.'
        ));

        $this->ensureIdsAreSnowflakes();

        return $this->user?->load('userSetting') ?: tap(
            User::with('userSetting')->findOrFail($this->userId),
            fn ($user) => $this->user = $user
        );
    }

    public function group(): Group
    {
        throw_unless(tenant(), new RuntimeException(
            'Group in widget secrets is accessed before tenant initialization.'
        ));

        $this->ensureIdsAreSnowflakes();

        return $this->group ?: tap(
            Group::findOrFail($this->groupId),
            fn ($group) => $this->group = $group
        );
    }

    public function settings(): GroupWidgetData
    {
        return $this
            ->group()
            ->settings
            ->widget;
    }

    private function ensureIdsAreSnowflakes(): void
    {
        // Some widget secrets use old IDs from before we migrated to snowflake
        // IDs. Here we ensure the IDs in this value object are the correct
        // snowflake IDs.
        tap(new MapIdToSnowflake, function ($mapToSnowflake) {
            $this->userId = $mapToSnowflake('user', $this->userId);
            $this->groupId = $mapToSnowflake('group', $this->groupId);
        });
    }
}
