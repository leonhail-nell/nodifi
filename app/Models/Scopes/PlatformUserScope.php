<?php

declare(strict_types=1);

namespace App\Models\Scopes;

use App\Enums\Platform;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Context;

class PlatformUserScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (! tenancy()->initialized) {
            return;
        }

        $builder->when(Context::has('platform-group'), function (Builder $builder) {
            $builder->whereHas('defaultGroup', function (Builder $builder) {
                $builder->where('destination_group_id', Context::get('platform-group')?->id);
            });
        })->where('platform', Context::get('platform')?->type ?: Platform::Nodifi);
    }
}
