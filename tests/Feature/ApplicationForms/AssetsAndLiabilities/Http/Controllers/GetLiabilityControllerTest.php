<?php

declare(strict_types=1);

use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\LiabilityFormData;
use App\Models\Application\Application;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('shows the liability', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $liability = FinancialObject::empty()
        ->addLiability(Liability::factory()->create([
            'kind_id' => Kinds\Liability::HECSHELP(),
        ]))
        ->attachApplication($application)
        ->liabilities->first();

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.forms.assets-liabilities.liabilities.show', [
        'application' => $application,
        'liability' => $liability,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response)->toHaveDataStructure(LiabilityFormData::class));
});
