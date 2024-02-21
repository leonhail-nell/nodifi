<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\CreditProposalDisclosures;

use App\Enums\CreditProposalDisclosureStatus;
use App\Models\Application as Models;
use App\Models\Application\CreditProposalDisclosure;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Queue;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Slow', 'DocumentGeneration', 'DocumentGeneration-CreditProposalDisclosure');

it('can create a credit proposal disclosure for a person', function () {
    Queue::fake();

    $application = Models\Application::factory()
        ->has(Models\Loan::factory())
        ->create();

    Passport::actingAs($this->resolveActor('admin'));

    $this
        ->postJson(route('applications.credit-proposal-disclosures.store', [
            $application,
        ]), [
            'client_lender_preference' => 'Testing',
            'why_this_lender' => 'Why not?',
            'looking_for' => 'money to buy a thing',
            'priorities' => 'first, second, and third',
            'needs_objectives' => 'i cannot tell you',
            'other_priorities' => 'i cannot tell you',
            'client_additional_payments' => 'no thanks',
            'client_settlement' => 'asap',
            'client_budgeted_monthly_repayment' => '100.00',
            'lender_name' => 'This is the lender',
        ])
        ->assertCreated();

    $this->assertDatabaseHas(Models\CreditProposalDisclosure::class, [
        'application_id' => $application->id,
        'status' => CreditProposalDisclosureStatus::Current->name,
        'client_lender_preference' => 'Testing',
        'why_this_lender' => 'Why not?',
        'looking_for' => 'money to buy a thing',
        'priorities' => 'first, second, and third',
        'needs_objectives' => 'i cannot tell you',
        'other_priorities' => 'i cannot tell you',
        'client_additional_payments' => 'no thanks',
        'client_settlement' => 'asap',
        'client_budgeted_monthly_repayment' => 100,
        'lender_name' => 'This is the lender',
    ]);

    $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);
});

it('ensures user has access to create disclosure', function (string $user, int $expected) {
    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()->has(Models\Loan::factory())->create();

    Passport::actingAs($this->resolveActor($user));

    $this
        ->postJson(route('applications.credit-proposal-disclosures.store', [
            $application,
        ]), [
            'client_lender_preference' => 'Testing',
            'why_this_lender' => 'Why not?',
            'looking_for' => 'money to buy a thing',
            'priorities' => 'first, second, and third',
            'needs_objectives' => 'i cannot tell you',
            'other_priorities' => 'i cannot tell you',
            'client_additional_payments' => 'no thanks',
            'client_settlement' => 'asap',
            'client_budgeted_monthly_repayment' => '100.00',
        ])
        ->assertStatus($expected);
})->with('permissionProvider');

it('allows group app manager with access', function () {
    Passport::actingAs($actor = $this->resolveActor('group_app_manager'));

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()->has(Models\Loan::factory())->create([
        'group_id' => $actor->groups->first()->id,
    ]);

    $this
        ->postJson(route('applications.credit-proposal-disclosures.store', [
            $application,
        ]), [
            'client_lender_preference' => 'Testing',
            'why_this_lender' => 'Why not?',
            'looking_for' => 'money to buy a thing',
            'priorities' => 'first, second, and third',
            'needs_objectives' => 'i cannot tell you',
            'other_priorities' => 'i cannot tell you',
            'client_additional_payments' => 'no thanks',
            'client_settlement' => 'asap',
            'client_budgeted_monthly_repayment' => '100.00',
        ])
        ->assertCreated();

    $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);
});

it('disallows regular group user', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()->has(Models\Loan::factory())->create([
        'group_id' => $actor->groups->first()->id,
    ]);

    $this
        ->postJson(route('applications.credit-proposal-disclosures.store', [
            $application,
        ]), [
            'client_lender_preference' => 'Testing',
            'why_this_lender' => 'Why not?',
            'looking_for' => 'money to buy a thing',
            'priorities' => 'first, second, and third',
            'needs_objectives' => 'i cannot tell you',
            'other_priorities' => 'i cannot tell you',
            'client_additional_payments' => 'no thanks',
            'client_settlement' => 'asap',
            'client_budgeted_monthly_repayment' => '100.00',
        ])
        ->assertForbidden();

    $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 0);
});

it('allows application owner to create credit proposal disclosure', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()->has(Models\Loan::factory())->create([
        'owner_user_id' => $actor->id,
    ]);

    $this
        ->postJson(route('applications.credit-proposal-disclosures.store', [
            $application,
        ]), [
            'client_lender_preference' => 'Testing',
            'why_this_lender' => 'Why not?',
            'looking_for' => 'money to buy a thing',
            'priorities' => 'first, second, and third',
            'needs_objectives' => 'i cannot tell you',
            'other_priorities' => 'i cannot tell you',
            'client_additional_payments' => 'no thanks',
            'client_settlement' => 'asap',
            'client_budgeted_monthly_repayment' => '100.00',
        ])
        ->assertCreated();

    $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);
});

it('allows creation of cpdd with very long input', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()->has(Models\Loan::factory())->create([
        'owner_user_id' => $actor->id,
    ]);

    $this
        ->postJson(route('applications.credit-proposal-disclosures.store', [
            $application,
        ]), [
            'client_lender_preference' => 'Testing',
            'why_this_lender' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
            'looking_for' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
            'priorities' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
            'needs_objectives' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
            'other_priorities' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
            'client_additional_payments' => 'no thanks',
            'client_settlement' => 'asap',
            'client_budgeted_monthly_repayment' => '100.00',
        ])
        ->assertCreated();

    $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);
});

it('allows application user to create credit proposal disclosure', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()->has(Models\Loan::factory())->owned()->create();
    $application->users()->attach($actor);

    $this
        ->postJson(route('applications.credit-proposal-disclosures.store', [
            $application,
        ]), [
            'client_lender_preference' => 'Testing',
            'why_this_lender' => 'Why not?',
            'looking_for' => 'money to buy a thing',
            'priorities' => 'first, second, and third',
            'needs_objectives' => 'i cannot tell you',
            'other_priorities' => 'i cannot tell you',
            'client_additional_payments' => 'no thanks',
            'client_settlement' => 'asap',
            'client_budgeted_monthly_repayment' => '100.00',
        ])
        ->assertCreated();

    $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);
});

test('a user cannot create credit proposal disclosure for another application', function () {
    Passport::actingAs($this->resolveActor('user'));

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()->has(Models\Loan::factory())->owned()->create();

    $this
        ->postJson(route('applications.credit-proposal-disclosures.store', [
            $application,
        ]), [
            'client_lender_preference' => 'Testing',
            'why_this_lender' => 'Why not?',
            'looking_for' => 'money to buy a thing',
            'priorities' => 'first, second, and third',
            'needs_objectives' => 'i cannot tell you',
            'other_priorities' => 'i cannot tell you',
            'client_additional_payments' => 'no thanks',
            'client_settlement' => 'asap',
            'client_budgeted_monthly_repayment' => '100.00',
        ])
        ->assertForbidden();

    $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 0);
});

it('does not duplicate a current credit disclosure', function () {
    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()
        ->owned()
        ->has(Models\Loan::factory()->pepper())
        ->create();

    $application->creditProposalDisclosures()->save(
        Models\CreditProposalDisclosure::factory([
            'client_lender_preference' => 'Testing',
            'why_this_lender' => 'Why not?',
            'looking_for' => 'money to buy a thing',
            'priorities' => 'first, second, and third',
            'needs_objectives' => 'i cannot tell you',
            'other_priorities' => 'i cannot tell you',
            'client_additional_payments' => 'no thanks',
            'client_settlement' => 'asap',
        ])->current()->make()
    );

    Passport::actingAs($application->owner);

    $this
        ->postJson(route('applications.credit-proposal-disclosures.store', [
            $application,
        ]), [
            'client_lender_preference' => 'Testing',
            'why_this_lender' => 'Why not?',
            'looking_for' => 'money to buy a thing',
            'priorities' => 'first, second, and third',
            'needs_objectives' => 'i cannot tell you',
            'other_priorities' => 'i cannot tell you',
            'client_additional_payments' => 'no thanks',
            'client_settlement' => 'asap',
            'client_budgeted_monthly_repayment' => '100.00',
        ])
        ->assertOk();

    $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);
});

it('voids existing and creates new credit proposal disclosure if details change', function (array $changes) {
    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()
        ->targetAssister()
        ->has(Models\Loan::factory()->pepper())
        ->has(CreditProposalDisclosure::factory([
            'client_lender_preference' => 'Testing',
            'why_this_lender' => 'Why not?',
            'looking_for' => 'money to buy a thing',
            'priorities' => 'first, second, and third',
            'needs_objectives' => "what's it to you?",
            'other_priorities' => 'i cannot tell you',
            'client_additional_payments' => 'no thanks',
            'client_settlement' => 'asap',
            'client_budgeted_monthly_repayment' => 120,
        ])->current())
        ->create();

    $disclosure = $application->creditProposalDisclosure;

    Passport::actingAs($this->resolveActor('admin'));

    $this
        ->postJson(
            route('applications.credit-proposal-disclosures.store', $application),
            $changed = array_merge($disclosure->only([
                'client_lender_preference',
                'why_this_lender',
                'looking_for',
                'priorities',
                'needs_objectives',
                'other_priorities',
                'client_additional_payments',
                'client_settlement',
                'client_budgeted_monthly_repayment',
            ]), $changes)
        )
        ->assertOk();

    $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);

    $this->assertDatabaseHas(Models\CreditProposalDisclosure::class, [
        'status' => CreditProposalDisclosureStatus::Current->name,
        ...$changed,
    ]);
})->with('creditProposalDisclosureChangeProvider');

dataset('permissionProvider', [
    'Admin' => ['admin', Response::HTTP_CREATED],
    'Tenant App Manager' => ['tenant_app_manager', Response::HTTP_CREATED],
    'Group App Manager' => ['group_app_manager', Response::HTTP_FORBIDDEN],
    'User' => ['user', Response::HTTP_FORBIDDEN],
]);

dataset('creditProposalDisclosureChangeProvider', [
    'Client lender preference' => [['client_lender_preference' => 'some other preference']],
    'Why this lender' => [['why_this_lender' => 'they seem nice']],
    'Looking for' => [['looking_for' => 'a good loan']],
    'Priorities' => [['priorities' => 'low repayments']],
    'Needs objectives' => [['needs_objectives' => 'none at all']],
    'Other priorities' => [['other_priorities' => 'none at all']],
    'Client additional payments' => [['client_additional_payments' => 'no thanks']],
    'Client settlement' => [['client_settlement' => 'whenever practical']],
]);
