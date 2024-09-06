<?php

declare(strict_types=1);

use App\Models\Application\ConnectorType;
use Laravel\Passport\Passport;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
)->group('Services');

it('returns active connector types', function () {
    Passport::actingAs($this->resolveActor('admin'));

    ConnectorType::factory()->inactive()->count(3)->create();

    $this
        ->getJson(route('connector-types.index'))
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'description',
                    'slug',
                ],
            ],
        ])
        ->assertJsonCount(12, 'data')
        ->assertJsonPath('data.6', [
            'id' => '5',
            'name' => 'Pepper Submission',
            'description' => 'Submit a Pepper finance application.',
            'slug' => 'connector-submission-pepper',
        ]);
});

it('fails to return connector types for unauthenticated user', function () {
    ConnectorType::factory()->inactive()->count(3)->create();

    $this
        ->getJson(route('connector-types.index'))
        ->assertUnauthorized();
});
