<?php

namespace App\Nova\Actions\Tenants;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;
use Laravel\Nova\Http\Requests\NovaRequest;

class Migrate extends Action
{
    use InteractsWithQueue, Queueable;

    public $withoutActionEvents = true;

    /**
     * Perform the action on the given models.
     */
    public function handle(ActionFields $fields, Collection $models)
    {
        $models->map(function ($model) {
            Artisan::call('tenants:migrate', [
                '--tenants' => [$model->id],
                '--force' => true,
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
