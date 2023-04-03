<?php

namespace App\Nova\Actions\Tenants;

use App\Nodifi\Facades\NodifiData;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Laravel\Nova\Actions\DestructiveAction;
use Laravel\Nova\Fields\ActionFields;
use Laravel\Nova\Http\Requests\NovaRequest;

class Refresh extends DestructiveAction
{
    public $withoutActionEvents = true;

    /**
     * Perform the action on the given models.
     */
    public function handle(ActionFields $fields, Collection $models)
    {
        $models->map(function ($model) use ($fields) {
            abort_if(
                NodifiData::isInProduction(),
                403,
                'Production environment detected. Refresh request denied. This function is disabled on production to prevent data loss resulting from user error. If you really do want to refresh this tenant, do it via CLI.'
            );

            // migrate refresh
            Artisan::call('tenants:migrate-fresh', [
                '--tenants' => [$model->id],
            ]);

            // seed
            app(Seed::class)->handle($fields, collect([$model]));
            app(Flex::class)->handle($fields, collect([$model]));
        });
    }

    /**
     * Get the fields available on the action.
     *
     * @return array
     */
    public function fields(NovaRequest $request)
    {
        return [];
    }
}
