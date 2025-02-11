<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\Concerns\MocksForrest;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksForrest::class,
)->group('Services');

beforeEach(function () {
    Storage::fake();
    Passport::actingAs($this->resolveActor('admin'));
});

it('can run template service with schema assertion', function () {
    $this
        ->postJson('api/v1/applications?run-template=consumer-individual&include=loan',
            [
                'data' => [
                    'type' => 'applications',
                    'attributes' => [
                        'finance-for-business-purposes' => 'No',
                    ],
                    'relationships' => [
                        'owner' => [
                            'data' => [
                                'type' => 'users',
                                'id' => '8',
                            ],
                        ],
                        'group' => [
                            'data' => [
                                'type' => 'groups',
                                'id' => '1',
                            ],
                        ],
                    ],
                ],
            ],
            $this->authenticateAs($this->resolveActor('user'))
        )
        ->assertStatus(201)
        ->assertJsonSchema('schemas/services/template.json');
});
