<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\Cpdd\UpdateCpddDetailsController;
use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\CreditProposalDisclosure;
use App\Models\Application\Lender;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

describe(UpdateCpddDetailsController::class, function () {
    it('authorises the endpoint', function () {
        $application = Application::factory()
            ->targetLender()
            ->consumerIndividual()
            ->create([
                'owner_user_id' => ($this->resolveActor('user'))->id,
            ]);

        patchJson(route('api.v2.applications.enablement.cpdd.update', [
            'application' => $application->guid,
        ]))
            ->assertUnauthorized();
    });

    it('returns forbidden when application does not require cpdd', function () {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $application = Application::factory()
            ->targetLender()
            ->consumerIndividual()
            ->create([
                'owner_user_id' => $actor->id,
            ]);

        patchJson(route('api.v2.applications.enablement.cpdd.update', [
            'application' => $application->guid,
        ]))
            ->assertForbidden();
    });

    it('creates CPDD if no CPDD exists on application', function () {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->userSetting()->update([
            'bid' => 0,
        ]);

        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::No,
            ])
            ->consumerIndividual()
            ->create([
                'owner_user_id' => $actor->id,
            ]);

        patchJson(
            route('api.v2.applications.enablement.cpdd.update', [
                'application' => $application->guid,
            ]),
            [
                'recommendationReason' => 'A really good reason',
            ]
        )
            ->assertNoContent();

        assertDatabaseHas('credit_proposal_disclosures', [
            'application_id' => $application->id,
            'tmd_client_recommendation_reason' => 'A really good reason',
        ]);
        assertDatabaseCount('credit_proposal_disclosures', 1);
    });

    it('updates cpdd recommendation reason', function () {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->userSetting()->update([
            'bid' => 0,
        ]);

        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::No,
            ])
            ->consumerIndividual()
            ->has(CreditProposalDisclosure::factory([
                'lender_id' => $lender = Lender::where('slug', LenderSlug::Pepper)->value('id'),
                'sent_at' => Date::now(),
            ])->current())
            ->create([
                'owner_user_id' => $actor->id,
            ]);

        $application->loan->actualLender()->associate($lender)->save();

        Passport::actingAs($actor);

        patchJson(
            route('api.v2.applications.enablement.cpdd.update', [
                'application' => $application->guid,
            ]),
            [
                'recommendationReason' => 'A really good reason',
            ]
        )
            ->assertNoContent();

        assertDatabaseHas('credit_proposal_disclosures', [
            'application_id' => $application->id,
            'tmd_client_recommendation_reason' => 'A really good reason',
        ]);
        assertDatabaseCount('credit_proposal_disclosures', 1);
    });
});
