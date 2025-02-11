<?php

declare(strict_types=1);

use App\Enums\CreditProposalDisclosureStatus;
use App\Enums\LenderSlug;
use App\Models\Application as Models;
use App\Models\Application\CreditProposalDisclosure;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('DocumentGeneration', 'DocumentGeneration-CreditProposalDisclosure');

it('shows the current credit proposal disclosure for a person', function () {
    Date::setTestNow('2023-08-11 16:15:00');

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()
        ->has(CreditProposalDisclosure::factory([
            'lender_id' => Models\Lender::where('slug', LenderSlug::Pepper)->value('id'),
            'tmd_client_fit' => false,
            'tmd_client_recommendation_reason' => "This is a test of the computer's navigational systems.",
            'referral_payment' => true,
            'referral_partner_name' => "Sam's Loans",
            'referral_fee_estimate' => 125,
            'sent_at' => Date::now(),
        ])->current())
        ->create();

    Passport::actingAs($this->resolveActor('admin'));

    $this
        ->getJson(route('applications.credit-proposal-disclosures.show', $application))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json('data.status'))->toBe(CreditProposalDisclosureStatus::Current->name);
            expect($response->json('data.tmd_client_fit'))->toBeFalse();
            expect($response->json('data.tmd_client_recommendation_reason'))->toBe("This is a test of the computer's navigational systems.");
            expect($response->json('data'))->toHaveKey('referral');
            expect($response->json('data.referral.partner_name'))->toBe("Sam's Loans");
            expect($response->json('data.referral.fee_estimate'))->toBe('$125.00');
            expect($response->json('data.sent_at'))->toBe(Date::now()->toJSON());
        });
});

it('ommits referral if not present', function () {
    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()
        ->has(CreditProposalDisclosure::factory([
            'referral_payment' => false,
            'referral_partner_name' => "Sam's Loans",
            'referral_fee_estimate' => 125,
        ])->current())
        ->create();

    Passport::actingAs($this->resolveActor('admin'));

    $this
        ->getJson(route('applications.credit-proposal-disclosures.show', $application))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            $this->assertArrayNotHasKey('referral', $response->json('data'));
        });
});

it('returns not found if there is no current credit proposal disclosure', function () {
    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()
        ->has(CreditProposalDisclosure::factory()->void())
        ->create();

    Passport::actingAs($this->resolveActor('admin'));

    $this
        ->getJson(route('applications.credit-proposal-disclosures.show', [
            $application,
        ]))
        ->assertNotFound();
});

it('ensures user has access to application', function (string $user, int $expected) {
    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()
        ->has(CreditProposalDisclosure::factory()->current())
        ->create();

    Passport::actingAs($this->resolveActor($user));

    $this
        ->getJson(route('applications.credit-proposal-disclosures.show', [
            $application,
        ]))
        ->assertStatus($expected);
})->with('permissionProvider');

it('allows group app manager with access', function () {
    Passport::actingAs($actor = $this->resolveActor('group_app_manager'));

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()
        ->has(CreditProposalDisclosure::factory()->current())
        ->create([
            'group_id' => $actor->groups->first()->id,
        ]);

    $this
        ->getJson(route('applications.credit-proposal-disclosures.show', $application))
        ->assertOk();
});

it('disallows regular group user', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()
        ->has(CreditProposalDisclosure::factory()->current())
        ->create([
            'group_id' => $actor->groups->first()->id,
        ]);

    $this
        ->getJson(route('applications.credit-proposal-disclosures.show', $application))
        ->assertForbidden();
});

it('allows application owner to view', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()
        ->has(CreditProposalDisclosure::factory()->current())
        ->create([
            'owner_user_id' => $actor->id,
        ]);

    $this
        ->getJson(route('applications.credit-proposal-disclosures.show', $application))
        ->assertOk();
});

it('allows application user to view', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()
        ->has(CreditProposalDisclosure::factory()->current())
        ->create([
            'owner_user_id' => $actor->id,
        ]);
    $application->users()->attach($actor);

    $this
        ->getJson(route('applications.credit-proposal-disclosures.show', $application))
        ->assertOk();
});

dataset('permissionProvider', function () {
    return [
        'Admin' => ['admin', Response::HTTP_OK],
        'Tenant App Manager' => ['tenant_app_manager', Response::HTTP_OK],
        'Group App Manager' => ['group_app_manager', Response::HTTP_FORBIDDEN],
        'User' => ['user', Response::HTTP_FORBIDDEN],
    ];
});
