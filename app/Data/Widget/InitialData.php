<?php

declare(strict_types=1);

namespace App\Data\Widget;

use App\Data\Groups\GroupData;
use App\Data\TenantData;
use App\Data\UserData;
use App\Models\Application\Group;
use App\User;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Stancl\Tenancy\Contracts\Tenant;

#[TypeScript]
class InitialData extends Data
{
    public function __construct(
        public UserData $user,
        public GroupData $group,
        public TenantData $tenant,
    ) {
    }

    public static function fromModels(User $user, Group $group, Tenant $tenant)
    {
        return new self(
            UserData::from($user),
            GroupData::from($group),
            TenantData::from($tenant)
        );
    }
}
