<?php

declare(strict_types=1);

use App\Crm\Individuals\Actions\AddIntroducerToIndividual;
use App\Crm\Individuals\Exceptions\IntroducerException;
use App\Enums\Platform;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(AddIntroducerToIndividual::class, function () {
    it('creates an introducer user with correct attributes', function () {
        $brokerGroup = Group::factory()->create();

        $introducerGroup = Group::factory()->create([
            'platform' => Platform::IntroducerPortal,
            'active' => true,
            'crm' => null,
        ]);

        $individual = Individual::factory()
            ->ownedByBrokerGroup($brokerGroup)
            ->create();

        $user = app(AddIntroducerToIndividual::class)->__invoke($individual, $introducerGroup);

        expect($user)
            ->toBeInstanceOf(User::class)
            ->first_name->toBe($individual->first_name)
            ->last_name->toBe($individual->last_name)
            ->email->toBe($individual->email ?: '')
            ->phone->toBe($individual->phone?->value())
            ->platform->toBe(Platform::IntroducerPortal->value)
            ->active->toBe(0)
            ->password->toBeNull()
            ->default_group_id->toBe($introducerGroup->id);

        expect($user)
            ->groups->toHaveCount(1)
            ->groups->first()->id->toBe($introducerGroup->id);

        expect($individual->refresh())
            ->introducerUsers->toHaveCount(1)
            ->introducerUsers->first()->id->toBe($user->id);
    });

    it('creates user settings with b2b and introducer flags enabled', function () {
        $brokerGroup = Group::factory()->create();

        $introducerGroup = Group::factory()->create([
            'platform' => Platform::IntroducerPortal,
            'active' => true,
            'crm' => null,
        ]);

        $individual = Individual::factory()
            ->ownedByBrokerGroup($brokerGroup)
            ->create();

        $user = app(AddIntroducerToIndividual::class)->__invoke($individual, $introducerGroup);

        expect($user->userSetting)
            ->not->toBeNull()
            ->b2b->toBe(1)
            ->introducer->toBeOne()
            ->introducer_email->toBe($individual->email)
            ->introducer_phone->value()->toBe($individual->phone->value());
    });

    it('allows multiple introducers on the same individual for different groups', function () {
        $brokerGroup = Group::factory()->create();

        $introducerGroup1 = Group::factory()->create([
            'platform' => Platform::IntroducerPortal,
            'active' => true,
            'crm' => null,
        ]);

        $introducerGroup2 = Group::factory()->create([
            'platform' => Platform::IntroducerPortal,
            'active' => true,
            'crm' => null,
        ]);

        $individual = Individual::factory()
            ->ownedByBrokerGroup($brokerGroup)
            ->create();

        app(AddIntroducerToIndividual::class)->__invoke($individual, $introducerGroup1);
        app(AddIntroducerToIndividual::class)->__invoke($individual, $introducerGroup2);

        expect($individual->refresh()->introducerUsers)->toHaveCount(2);
    });

    it('throws IntroducerException when individual is already an introducer for that group', function () {
        $brokerGroup = Group::factory()->create();

        $introducerGroup = Group::factory()->create([
            'platform' => Platform::IntroducerPortal,
            'active' => true,
            'crm' => null,
        ]);

        $individual = Individual::factory()
            ->ownedByBrokerGroup($brokerGroup)
            ->create();

        // Scaffold the pre-existing introducer relationship directly via factories.
        $existingUser = User::factory()
            ->for($introducerGroup, 'defaultGroup')
            ->hasAttached($introducerGroup)
            ->create([
                'platform' => Platform::IntroducerPortal,
                'active' => false,
                'password' => null,
            ]);

        $individual->introducerUsers()->attach($existingUser);

        expect(fn () => app(AddIntroducerToIndividual::class)->__invoke($individual, $introducerGroup))
            ->toThrow(IntroducerException::class);

        // Guard that no duplicate user was created.
        expect($individual->refresh()->introducerUsers)->toHaveCount(1);
    });

    it('throws when group platform is not IntroducerPortal', function () {
        $brokerGroup = Group::factory()->create();

        $nonIntroducerGroup = Group::factory()->create([
            'platform' => Platform::Afx,
            'active' => true,
            'crm' => null,
        ]);

        $individual = Individual::factory()
            ->ownedByBrokerGroup($brokerGroup)
            ->create();

        expect(fn () => app(AddIntroducerToIndividual::class)->__invoke($individual, $nonIntroducerGroup))
            ->toThrow(RuntimeException::class);
    });

    it('handles individuals with null phone numbers', function () {
        $brokerGroup = Group::factory()->create();

        $introducerGroup = Group::factory()->create([
            'platform' => Platform::IntroducerPortal,
            'active' => true,
            'crm' => null,
        ]);

        $individual = Individual::factory()
            ->ownedByBrokerGroup($brokerGroup)
            ->create(['phone' => null]);

        $user = app(AddIntroducerToIndividual::class)->__invoke($individual, $introducerGroup);

        expect($user)
            ->phone->toBeNull()
            ->userSetting->introducer_phone->toBeNull();
    });
});
