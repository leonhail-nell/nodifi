<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\YesNo;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\Form;
use App\User;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
);

it('creates a lead', function () {
    $user = User::factory()->groupAppManager()->withDefaultGroup()->create();

    $this
        ->postJson(route('api.v2.unbounce.lead'), [
            'group_id' => $user->default_group_id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.doe@gmail.com',
            'phone' => '0455555555',
            'action' => 'lead',
            'amount' => 50000,
        ])
        ->assertStatus(201);

    expect($lead = Lead::first())
        ->not()->toBeNull()
        ->application_id->not()->toBeNull()
        ->person_1_first_name->toBe('John')
        ->person_1_last_name->toBe('Doe')
        ->person_1_mobile->toBe('0455555555')
        ->person_1_email->toBe('john.doe@gmail.com')
        ->form->toBe(Form::unbounce())
        ->finance_for_business_purposes->toBe(YesNo::No->value);

    expect($lead->application)
        ->owner_user_id->toBe($user->id)
        ->group_id->toBe($user->default_group_id);
});

it('invites user if action is invite', function () {
    $user = User::factory()->groupAppManager()->withDefaultGroup()->create();

    $this
        ->postJson(route('api.v2.unbounce.lead'), [
            'group_id' => $user->default_group_id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.doe@gmail.com',
            'phone' => '0455555555',
            'action' => 'invite',
            'amount' => 50000,
        ])
        ->assertStatus(302);

    expect(User::firstWhere('email', 'john.doe@gmail.com'))
        ->not()
        ->toBeNull();
});
