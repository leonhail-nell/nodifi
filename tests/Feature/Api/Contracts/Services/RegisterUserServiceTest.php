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

it('can register a user', function () {
    $this
        ->post(route('run-service', 'register-user'), [
            'data' => [
                'first-name' => 'Hoity',
                'last-name' => "O'Toity",
                'email' => 'hoity.otoity@nodifi.com.au',
                'password' => 'Secret123!',
            ],
        ])
        ->assertCreated()
        ->assertJsonSchema('schemas/services/register-user.json');
});
