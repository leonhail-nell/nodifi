<?php

declare(strict_types=1);

namespace App\Auth;

use App\Models\Application\Group;
use App\Models\Application\Platform;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Support\Facades\Context;

class NodifiUserProvider extends EloquentUserProvider
{
    public function newModelQuery($model = null)
    {
        /** @var Platform|null $platform */
        $platform = Context::get('platform');

        /** @var Group|null $platformGroup */
        $platformGroup = Context::get('platform-group');

        return parent::newModelQuery($model)
            ->when($platformGroup && $platform?->isIntroducer(), fn ($query) => $query->whereHas('defaultGroup', fn ($q) => $q->where('destination_group_id', $platformGroup?->id)))
            ->when($platformGroup && $platform?->isCustomerPortal(), fn ($query) => $query->whereHas('userSetting', fn ($q) => $q->where('b2b', false))->where('default_group_id', $platformGroup?->id))
            ->when($platform, fn ($query) => $query->where('platform', $platform?->type->value))
            ->where(fn ($q) => $q
                ->whereHas('defaultGroup', fn ($q) => $q->where('active', 1))
                ->orWhereNull('default_group_id')
            )
            ->where('active', 1);
    }
}
