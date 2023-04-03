<?php

namespace App\Nova\Actions\Tenants;

use App\Nodifi\Facades\NodifiData;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Laravel\Nova\Actions\DestructiveAction;
use Laravel\Nova\Fields\ActionFields;
use Laravel\Nova\Http\Requests\NovaRequest;

class Delete extends DestructiveAction
{
    public $withoutActionEvents = true;

    /**
     * Perform the action on the given models.
     */
    public function handle(ActionFields $fields, Collection $models)
    {
        $models->map(function ($model) {
            abort_if(
                NodifiData::isInProduction(),
                403,
                'Production environment detected. Delete request denied. This function is disabled on production to prevent data loss resulting from user error. If you really do want to delete this tenant, do it via CLI.'
            );

            Artisan::call('tenants:delete', [
                '--tenants' => $model->id, // note: this custom command takes just 1 tenant id (string) not an array like the tenant commands from the package
                '--database' => true,
                '--no-interaction' => true,
                '--force' => true, // note: will not run in production env since the feature will be hidden from the admin dashboard
            ]);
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
