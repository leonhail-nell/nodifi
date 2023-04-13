<?php

namespace App\Nova\Actions\Tenants;

use App\Jobs\GenerateFlowConfig;
use App\Models\Flex\Flow;
use Database\Seeders\Flex\V1\FlexSeeder;
use Database\Seeders\Flex\V1\Flows\FlowSeeder;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;
use Laravel\Nova\Http\Requests\NovaRequest;

class Flex extends Action
{
    use InteractsWithQueue, Queueable;

    public $withoutActionEvents = true;

    /**
     * Perform the action on the given models.
     */
    public function handle(ActionFields $fields, Collection $models)
    {
        $models->map(function ($model) {
            // setup flex (seed and generate config)
            foreach ([FlexSeeder::class, FlowSeeder::class] as $class) {
                Artisan::call('tenants:seed', [
                    '--tenants' => [$model->id],
                    '--class' => $class,
                    '--force' => true,
                ]);
            }

            // generate flow configs
            tenancy()->find($model->id)
                ->run(fn () => Flow::pluck('id'))
                ->each(fn (int $flow) => GenerateFlowConfig::dispatch($model->id, $flow));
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
