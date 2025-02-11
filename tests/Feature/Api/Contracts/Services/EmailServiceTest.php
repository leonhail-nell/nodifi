<?php

declare(strict_types=1);

use App\Mail\SendMail;
use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Support\Facades\Mail;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
)->group('Services');

beforeEach(function () {
    Mail::fake();
    Passport::actingAs($this->resolveActor('admin'));
});

it('can email a user', function () {
    /** @var \App\User */
    $user = User::factory()->create();

    $this
        ->withResourceType('users')
        ->doUpdate([
            'type' => 'users',
            'id' => (string) $user->getKey(),
        ], [
            'run-email' => ['template' => 'welcome'],
        ])
        ->assertOk()
        ->assertJsonSchema('schemas/services/email.json');

    Mail::assertSent(SendMail::class);
});
