<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Liability;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Support\Carbon;
use Laravel\Passport\Passport;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
    MocksSnowflakes::class,
);

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('can create a liability resource', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->create();

    $this
        ->withResourceType('liabilities')
        ->doCreate([
            'type' => 'liabilities',
            'attributes' => [
                'amount-financed' => 1728760.92,
                'amount-owing' => 53464.13,
                'credit-limit' => 194089.78,
                'description-other' => 'Eos amet consequatur et vero libero qui.',
                'end-date' => '2014-04-10',
                'financial-institution' => 'AMP',
                'interest-rate' => 247539773.34,
                'liability-description' => 'Laborum votibus necessitatibus.',
                'loan-account-number' => '45025204',
                'mortgage-structure' => 'Total Term',
                'other-institution' => 'Lilly Torphy',
                'to-be-paid-out' => 'Yes',
                'lender-wisr-close-account' => 0,
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])
        ->assertStatus(201)
        ->assertJsonSchema('schemas/liability.show.json');
});

it('can update liability resource', function () {
    Carbon::setTestNow('2022-11-24 00:00:00');

    /** @var \App\Models\Application\Liability */
    $liability = Liability::factory()->create();

    /** @var \App\Models\Application\Application */
    $application = Application::factory()->create();

    $this
        ->withResourceType('liabilities')
        ->doUpdate([
            'type' => 'liabilities',
            'id' => (string) $liability->getKey(),
            'attributes' => [
                'amount-financed' => 1728760.92,
                'amount-owing' => 53464.13,
                'credit-limit' => 194089.78,
                'description-other' => 'Eos amet consequatur et vero libero qui.',
                'end-date' => '2014-04-10',
                'financial-institution' => 'AMP',
                'interest-rate' => 247539773.34,
                'liability-description' => 'Laborum votibus necessitatibus.',
                'loan-account-number' => '45025204',
                'mortgage-structure' => 'Total Term',
                'other-institution' => 'Lilly Torphy',
                'to-be-paid-out' => 'Yes',
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])
        ->assertOk()
        ->assertJsonSchema('schemas/liability.show.json');
});

it('can delete any liability', function () {
    /** @var \App\Models\Application\Liability */
    $liability = Liability::factory()->create();

    $this
        ->withResourceType('liabilities')
        ->doDelete($liability->getKey())
        ->assertStatus(204);
});
