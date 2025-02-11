<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Services');

beforeEach(function () {
    Storage::fake();
    Passport::actingAs($this->resolveActor('admin'));
});

it('can get init page service details', function () {
    $this
        ->postJson(route('run-service', 'init-page'), [
            'data' => [
                'type' => 'init-page',
            ],
        ], $this->authenticateAs($this->resolveActor('user')))
        ->assertOk()
        ->assertJsonSchema('schemas/services/init-page.json');
});
