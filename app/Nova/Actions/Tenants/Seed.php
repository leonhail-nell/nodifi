<?php

namespace App\Nova\Actions\Tenants;

use App\Tenant;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;
use Laravel\Nova\Http\Requests\NovaRequest;

class Seed extends Action
{
    use InteractsWithQueue, Queueable;

    public $withoutActionEvents = true;

    /**
     * Perform the action on the given models.
     */
    public function handle(ActionFields $fields, Collection $models)
    {
        $models->map(function ($model) {
            Artisan::call('tenants:seed', [
                '--tenants' => [$model->id],
                '--class' => DatabaseSeeder::class,
                '--force' => true,
            ]);

            $domain = $this->getTenantDomain($model->id);

            $tenantDatabaseSeederClass = "Database\\Seeders\\Tenant\\{$domain}\\{$domain}DatabaseSeeder";

            if (class_exists($tenantDatabaseSeederClass)) {
                Artisan::call('tenants:seed', [
                    '--tenants' => [$model->id],
                    '--class' => $tenantDatabaseSeederClass,
                    '--force' => true,
                ]);

                $model->update([
                    'data->name' => defined("{$tenantDatabaseSeederClass}::TENANT_NAME") ? $tenantDatabaseSeederClass::TENANT_NAME : 'Nodifi',
                ]);
            }
        });
    }

    private function getTenantDomain($id): string
    {
        return (string) Str::of($this->getTenant($id)->domains->first()?->domain)
            ->before('.')
            ->ucwords('-')
            ->replace('-', '');
    }

    private function getTenant($id): ?Tenant
    {
        /** @psalm-var \App\Tenant|null */
        return tenancy()->model()->with('domains')->find($id);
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
