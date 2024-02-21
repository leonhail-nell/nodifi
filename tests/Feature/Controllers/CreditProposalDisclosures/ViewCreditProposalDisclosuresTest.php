<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\CreditProposalDisclosures;

use App\Documents\DataTransferObjects\Loan;
use App\Enums\CreditProposalDisclosureStatus;
use App\Enums\LenderSlug;
use App\Models\Application as Models;
use Illuminate\Http\Response;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('DocumentGeneration', 'DocumentGeneration-CreditProposalDisclosure');

it('lists all credit proposal disclosures for an application', function () {
    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()->has(Models\Loan::factory()->pepper())->create();

    $application
        ->creditProposalDisclosures()
        ->saveMany([
            Models\CreditProposalDisclosure::factory()->current()->for($application)->make([
                'lender_id' => $application->loan->actual_lender_id,
                'fingerprint' => Loan::fromLoan($application->loan)->fingerprint(),
                'tmd_client_fit' => null,
                'referral_payment' => null,
            ]),
            ...Models\CreditProposalDisclosure::factory(2)->void()->for($application)->sequence(
                ['tmd_client_fit' => true, 'referral_payment' => false, 'created_at' => '2023-07-02 15:46:00'],
                ['tmd_client_fit' => false, 'referral_payment' => true, 'created_at' => '2023-07-08 15:46:00'],
            )->make(),
        ]);

    Passport::actingAs($this->resolveActor('admin'));

    $response = $this
        ->getJson(route('applications.credit-proposal-disclosures.index', [
            $application,
        ]))
        ->assertOk()
        ->assertJsonCount(3, 'data');

    $this->assertSame(CreditProposalDisclosureStatus::Current->name, $response->json('data.0.status'));
    $this->assertNull($response->json('data.0.tmd_client_fit'));
    $this->assertNull($response->json('data.0.referral_payment'));

    $this->assertSame(CreditProposalDisclosureStatus::Void->name, $response->json('data.1.status'));
    $this->assertFalse($response->json('data.1.tmd_client_fit'));
    $this->assertArrayHasKey('referral', $response->json('data.1'));

    $this->assertSame(CreditProposalDisclosureStatus::Void->name, $response->json('data.2.status'));
    $this->assertTrue($response->json('data.2.tmd_client_fit'));
    $this->assertArrayNotHasKey('referral', $response->json('data.2'));

    $this->assertSame(LenderSlug::Pepper->name, $response->json('data.0.lender_name'));
});

it('ensures user has access to application', function (string $user, int $expected) {
    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()->create();

    Passport::actingAs($this->resolveActor($user));

    $this
        ->getJson(route('applications.credit-proposal-disclosures.index', $application))
        ->assertStatus($expected);
})->with('permissionProvider');

it('allows group access manager with access', function () {
    Passport::actingAs($actor = $this->resolveActor('group_app_manager'));

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()->create([
        'group_id' => $actor->groups->first()->id,
    ]);

    $application->creditProposalDisclosures()->save(
        Models\CreditProposalDisclosure::factory()->current()->make()
    );

    $this
        ->getJson(route('applications.credit-proposal-disclosures.index', $application))
        ->assertOk();
});

it('disallows regular group user', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()->create([
        'group_id' => $actor->groups->first()->id,
    ]);

    $application->creditProposalDisclosures()->save(
        Models\CreditProposalDisclosure::factory()->current()->make()
    );

    $this
        ->getJson(route('applications.credit-proposal-disclosures.index', $application))
        ->assertForbidden();
});

it('allows application owner to view', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()->create([
        'owner_user_id' => $actor->id,
    ]);

    $application->creditProposalDisclosures()->save(
        Models\CreditProposalDisclosure::factory()->current()->make()
    );

    $this
        ->getJson(route('applications.credit-proposal-disclosures.index', $application))
        ->assertOk();
});

it('allows application user to view', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()->create([
        'owner_user_id' => $actor->id,
    ]);
    $application->users()->attach($actor);

    $application->creditProposalDisclosures()->save(
        Models\CreditProposalDisclosure::factory()->current()->make()
    );

    $this
        ->getJson(route('applications.credit-proposal-disclosures.index', $application))
        ->assertOk();
});

it('populates the lender name', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()->has(Models\Loan::factory()->pepper())->create();

    $application->users()->attach($actor);

    $application->creditProposalDisclosures()->save(
        Models\CreditProposalDisclosure::factory()->current()->make([
            'lender_id' => $application->loan->actual_lender_id,
        ])
    );

    $response = $this
        ->getJson(route('applications.credit-proposal-disclosures.index', $application))
        ->assertOk();

    $this->assertSame(LenderSlug::Pepper->name, $response->json('data.0.lender_name'));
});

dataset('permissionProvider', [
    'Admin' => ['admin', Response::HTTP_OK],
    'Tenant App Manager' => ['tenant_app_manager', Response::HTTP_OK],
    'Group App Manager' => ['group_app_manager', Response::HTTP_FORBIDDEN],
    'User' => ['user', Response::HTTP_FORBIDDEN],
]);
