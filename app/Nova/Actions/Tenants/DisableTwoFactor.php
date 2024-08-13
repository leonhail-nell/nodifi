<?php

declare(strict_types=1);

namespace App\Nova\Actions\Tenants;

use App\Actions\Fortify\DisableTwoFactor as FortifyDisableTwoFactor;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Collection;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;

class DisableTwoFactor extends Action
{
    use InteractsWithQueue, Queueable;

    public $name = 'Reset Two Factor Authentication';

    public function handle(ActionFields $fields, Collection $models)
    {
        $models->each(fn ($model) => (new FortifyDisableTwoFactor())->__invoke($model));
    }
}
