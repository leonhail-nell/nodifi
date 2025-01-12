<?php

declare(strict_types=1);

namespace App\Nova\Actions\Tenants;

use App\Models\Application\ReferralHubAgreement;
use App\ReferralHubs\Actions;
use Illuminate\Support\Collection;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;

class GenerateReferralHubAgreementDocument extends Action
{
    public function __construct(
        private readonly Actions\Agreement\GenerateReferralHubAgreementDocument $generateReferralHubAgreementDocument,
    ) {}

    public function handle(ActionFields $fields, Collection $models): void
    {
        $models->each(fn (ReferralHubAgreement $agreement) => $this->generateReferralHubAgreementDocument->__invoke($agreement));
    }
}
