<?php

declare(strict_types=1);

namespace App\Nova\Actions\Tenants;

use App\ReferralHubs\Actions\Agreement\CreateInitialReferralHubAgreements;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Collection;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;

class CreateDefaultAgreements extends Action
{
    use InteractsWithQueue, Queueable;

    public $name = 'Generate Default Agreements';

    public function __construct(
        private CreateInitialReferralHubAgreements $createInitialReferralHubAgreements,
    ) {}

    /**
     * Perform the action on the given models.
     *
     * @return mixed
     */
    public function handle(ActionFields $fields, Collection $models)
    {
        $models->each(fn ($model) => $this->createInitialReferralHubAgreements->__invoke($model));
    }
}
