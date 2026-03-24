<?php

declare(strict_types=1);

use App\Crm\Actions\FindMatchingIndividualForPerson;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Values\AustralianPhoneNumber;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(FindMatchingIndividualForPerson::class, function () {
    it('returns unmatched when no individuals exist in the group', function () {
        $group = Group::factory()->newcrm()->create();
        $person = Person::factory()->for(Application::factory()->create())->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
        ]);

        $outcome = app(FindMatchingIndividualForPerson::class)->__invoke($person, $group->individuals);

        expect($outcome->isUnmatched())->toBeTrue();
    });

    it('returns unmatched when name does not match any individual', function () {
        $group = Group::factory()->newcrm()->create();

        Individual::factory()->ownedByBrokerGroup($group)->create([
            'first_name' => 'Jane',
            'last_name' => 'Doe',
        ]);

        $person = Person::factory()->for(Application::factory()->create())->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
        ]);

        $outcome = app(FindMatchingIndividualForPerson::class)->__invoke($person, $group->individuals);

        expect($outcome->isUnmatched())->toBeTrue();
    });

    it('matches by name alone when neither side has email or phone', function () {
        $group = Group::factory()->newcrm()->create();

        $individual = Individual::factory()->ownedByBrokerGroup($group)->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => null,
            'phone' => null,
        ]);

        $person = Person::factory()->for(Application::factory()->create())->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => null,
            'mobile_phone' => null,
            'other_phone' => null,
        ]);

        $outcome = app(FindMatchingIndividualForPerson::class)->__invoke($person, $group->individuals);

        expect($outcome->isMatched())->toBeTrue()
            ->and($outcome->individual->id)->toBe($individual->id);
    });

    it('matches case-insensitively on name', function () {
        $group = Group::factory()->newcrm()->create();

        $individual = Individual::factory()->ownedByBrokerGroup($group)->create([
            'first_name' => 'JOHN',
            'last_name' => 'SMITH',
            'email' => null,
            'phone' => null,
        ]);

        $person = Person::factory()->for(Application::factory()->create())->create([
            'first_name' => 'john',
            'last_name' => 'smith',
            'email' => null,
            'mobile_phone' => null,
            'other_phone' => null,
        ]);

        $outcome = app(FindMatchingIndividualForPerson::class)->__invoke($person, $group->individuals);

        expect($outcome->isMatched())->toBeTrue()
            ->and($outcome->individual->id)->toBe($individual->id);
    });

    it('selects the individual with matching email over one with conflicting email', function () {
        $group = Group::factory()->newcrm()->create();

        // This individual has same name and email as person
        $matchingIndividual = Individual::factory()->ownedByBrokerGroup($group)->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => 'john@example.test',
            'phone' => null,
        ]);

        // This individual has same name but different email — disqualified
        Individual::factory()->ownedByBrokerGroup($group)->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => 'other@example.test',
            'phone' => null,
        ]);

        $person = Person::factory()->for(Application::factory()->create())->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => 'john@example.test',
            'mobile_phone' => null,
            'other_phone' => null,
        ]);

        $outcome = app(FindMatchingIndividualForPerson::class)->__invoke($person, $group->individuals);

        expect($outcome->isMatched())->toBeTrue()
            ->and($outcome->individual->id)->toBe($matchingIndividual->id);
    });

    it('disqualifies when both have conflicting email', function () {
        $group = Group::factory()->newcrm()->create();

        Individual::factory()->ownedByBrokerGroup($group)->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => 'other@example.test',
            'phone' => null,
        ]);

        $person = Person::factory()->for(Application::factory()->create())->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => 'john@example.test',
            'mobile_phone' => null,
            'other_phone' => null,
        ]);

        $outcome = app(FindMatchingIndividualForPerson::class)->__invoke($person, $group->individuals);

        expect($outcome->isUnmatched())->toBeTrue();
    });

    it('selects the individual with matching mobile phone over one with conflicting phone', function () {
        $group = Group::factory()->newcrm()->create();

        $matchingIndividual = Individual::factory()->ownedByBrokerGroup($group)->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => null,
            'phone' => AustralianPhoneNumber::make('0412345678'),
        ]);

        // Individual with different phone — disqualified
        Individual::factory()->ownedByBrokerGroup($group)->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => null,
            'phone' => AustralianPhoneNumber::make('0498765432'),
        ]);

        $person = Person::factory()->for(Application::factory()->create())->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => null,
            'mobile_phone' => '0412345678',
            'other_phone' => null,
        ]);

        $outcome = app(FindMatchingIndividualForPerson::class)->__invoke($person, $group->individuals);

        expect($outcome->isMatched())->toBeTrue()
            ->and($outcome->individual->id)->toBe($matchingIndividual->id);
    });

    it('matches when other_phone matches individual phone', function () {
        $group = Group::factory()->newcrm()->create();

        $matchingIndividual = Individual::factory()->ownedByBrokerGroup($group)->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => null,
            'phone' => AustralianPhoneNumber::make('0412345678'),
        ]);

        $person = Person::factory()->for(Application::factory()->create())->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => null,
            'mobile_phone' => null,
            'other_phone' => '0412345678',
        ]);

        $outcome = app(FindMatchingIndividualForPerson::class)->__invoke($person, $group->individuals);

        expect($outcome->isMatched())->toBeTrue()
            ->and($outcome->individual->id)->toBe($matchingIndividual->id);
    });

    it('disqualifies when both have conflicting phone', function () {
        $group = Group::factory()->newcrm()->create();

        Individual::factory()->ownedByBrokerGroup($group)->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => null,
            'phone' => AustralianPhoneNumber::make('0498765432'),
        ]);

        $person = Person::factory()->for(Application::factory()->create())->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => null,
            'mobile_phone' => '0412345678',
            'other_phone' => null,
        ]);

        $outcome = app(FindMatchingIndividualForPerson::class)->__invoke($person, $group->individuals);

        expect($outcome->isUnmatched())->toBeTrue();
    });

    it('is ambiguous when multiple name-matched individuals survive scoring with equal highest scores', function () {
        $group = Group::factory()->newcrm()->create();

        $individual1 = Individual::factory()->ownedByBrokerGroup($group)->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => null,
            'phone' => null,
        ]);

        $individual2 = Individual::factory()->ownedByBrokerGroup($group)->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => null,
            'phone' => null,
        ]);

        $person = Person::factory()->for(Application::factory()->create())->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => null,
            'mobile_phone' => null,
            'other_phone' => null,
        ]);

        $outcome = app(FindMatchingIndividualForPerson::class)->__invoke($person, $group->individuals);

        expect($outcome->isAmbiguous())->toBeTrue()
            ->and($outcome->candidates->pluck('id')->sort()->values())
            ->toEqual(collect([$individual1->id, $individual2->id])->sort()->values());
    });

    it('selects the individual with both email and phone match over one with email match only', function () {
        $group = Group::factory()->newcrm()->create();

        $winner = Individual::factory()->ownedByBrokerGroup($group)->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => 'john@example.test',
            'phone' => AustralianPhoneNumber::make('0412345678'),
        ]);

        // Same name, email matches but no phone — score 2
        Individual::factory()->ownedByBrokerGroup($group)->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => 'john@example.test',
            'phone' => null,
        ]);

        $person = Person::factory()->for(Application::factory()->create())->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => 'john@example.test',
            'mobile_phone' => '0412345678',
            'other_phone' => null,
        ]);

        $outcome = app(FindMatchingIndividualForPerson::class)->__invoke($person, $group->individuals);

        expect($outcome->isMatched())->toBeTrue()
            ->and($outcome->individual->id)->toBe($winner->id);
    });

    it('does not match individuals from other groups', function () {
        $group = Group::factory()->newcrm()->create();
        $otherGroup = Group::factory()->newcrm()->create();

        Individual::factory()->ownedByBrokerGroup($otherGroup)->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => null,
            'phone' => null,
        ]);

        $person = Person::factory()->for(Application::factory()->create())->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => null,
            'mobile_phone' => null,
            'other_phone' => null,
        ]);

        $outcome = app(FindMatchingIndividualForPerson::class)->__invoke($person, $group->individuals);

        expect($outcome->isUnmatched())->toBeTrue();
    });

    it('treats missing email on one side as neutral (0)', function () {
        $group = Group::factory()->newcrm()->create();

        // Individual has email but person does not — neutral (not disqualified)
        $individual = Individual::factory()->ownedByBrokerGroup($group)->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => 'individual@example.test',
            'phone' => null,
        ]);

        $person = Person::factory()->for(Application::factory()->create())->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => null,
            'mobile_phone' => null,
            'other_phone' => null,
        ]);

        $outcome = app(FindMatchingIndividualForPerson::class)->__invoke($person, $group->individuals);

        // Still matches (score 0 from name gate, no conflict from missing email)
        expect($outcome->isMatched())->toBeTrue()
            ->and($outcome->individual->id)->toBe($individual->id);
    });
});
