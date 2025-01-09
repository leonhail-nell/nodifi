<?php

declare(strict_types=1);

namespace App\Nova\Actions\Tenants;

use App\ReferralHubs\Jobs;
use Illuminate\Support\Collection;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Http\Requests\NovaRequest;

class GenerateReferralHubAgreementDocument extends Action
{
    public function handle(ActionFields $fields, Collection $models): void
    {
        $models->each(fn ($model) => $fields->get('synchronous')
            ? Jobs\GenerateReferralHubAgreementDocument::dispatchSync($model)
            : Jobs\GenerateReferralHubAgreementDocument::dispatch($model)
        );
    }

    public function fields(NovaRequest $request): array
    {
        return [
            Boolean::make('Synchronous?', 'synchronous'),
        ];
    }
}
