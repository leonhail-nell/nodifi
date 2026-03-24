<?php

declare(strict_types=1);

use App\Crm\Actions\FindMatchingOrganisationForBusiness;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(FindMatchingOrganisationForBusiness::class, function () {
    it('returns unmatched when no organisations exist in the group', function () {
        $group = Group::factory()->newcrm()->create();
        $business = Business::factory()->withApplication()->create([
            'business_legal_name' => 'Acme Pty Ltd',
            'abn_number' => '12345678901',
            'acn_number' => null,
            'registered_business_name' => null,
        ]);

        $outcome = app(FindMatchingOrganisationForBusiness::class)->__invoke($business, $group->organisations);

        expect($outcome->isUnmatched())->toBeTrue();
    });

    it('returns unmatched when business has no identifiers', function () {
        $group = Group::factory()->newcrm()->create();

        Organisation::factory()->ownedByBrokerGroup($group)->company()->create([
            'abn' => '12345678901',
            'legal_name' => 'Some Company',
        ]);

        $business = Business::factory()->withApplication()->create([
            'business_legal_name' => null,
            'abn_number' => null,
            'acn_number' => null,
            'registered_business_name' => null,
        ]);

        $outcome = app(FindMatchingOrganisationForBusiness::class)->__invoke($business, $group->organisations);

        expect($outcome->isUnmatched())->toBeTrue();
    });

    it('selects the organisation with matching ABN over one with conflicting ABN', function () {
        $group = Group::factory()->newcrm()->create();

        $matchingOrg = Organisation::factory()->ownedByBrokerGroup($group)->company()->create([
            'abn' => '12345678901',
            'legal_name' => null,
            'business_name' => null,
        ]);

        // Different ABN — disqualified
        Organisation::factory()->ownedByBrokerGroup($group)->company()->create([
            'abn' => '99999999999',
            'legal_name' => null,
            'business_name' => null,
        ]);

        $business = Business::factory()->withApplication()->create([
            'abn_number' => '12345678901',
            'acn_number' => null,
            'business_legal_name' => null,
            'registered_business_name' => null,
        ]);

        $outcome = app(FindMatchingOrganisationForBusiness::class)->__invoke($business, $group->organisations);

        expect($outcome->isMatched())->toBeTrue()
            ->and($outcome->organisation->id)->toBe($matchingOrg->id);
    });

    it('disqualifies on ABN conflict', function () {
        $group = Group::factory()->newcrm()->create();

        Organisation::factory()->ownedByBrokerGroup($group)->company()->create([
            'abn' => '99999999999',
            'legal_name' => null,
            'business_name' => null,
        ]);

        $business = Business::factory()->withApplication()->create([
            'abn_number' => '12345678901',
            'acn_number' => null,
            'business_legal_name' => null,
            'registered_business_name' => null,
        ]);

        $outcome = app(FindMatchingOrganisationForBusiness::class)->__invoke($business, $group->organisations);

        expect($outcome->isUnmatched())->toBeTrue();
    });

    it('matches on ACN', function () {
        $group = Group::factory()->newcrm()->create();

        $matchingOrg = Organisation::factory()->ownedByBrokerGroup($group)->company()->create([
            'abn' => null,
            'acn' => '123456789',
            'legal_name' => null,
            'business_name' => null,
        ]);

        $business = Business::factory()->withApplication()->create([
            'abn_number' => null,
            'acn_number' => '123456789',
            'business_legal_name' => null,
            'registered_business_name' => null,
        ]);

        $outcome = app(FindMatchingOrganisationForBusiness::class)->__invoke($business, $group->organisations);

        expect($outcome->isMatched())->toBeTrue()
            ->and($outcome->organisation->id)->toBe($matchingOrg->id);
    });

    it('disqualifies on ACN conflict', function () {
        $group = Group::factory()->newcrm()->create();

        Organisation::factory()->ownedByBrokerGroup($group)->company()->create([
            'abn' => null,
            'acn' => '999999999',
            'legal_name' => null,
            'business_name' => null,
        ]);

        $business = Business::factory()->withApplication()->create([
            'abn_number' => null,
            'acn_number' => '123456789',
            'business_legal_name' => null,
            'registered_business_name' => null,
        ]);

        $outcome = app(FindMatchingOrganisationForBusiness::class)->__invoke($business, $group->organisations);

        expect($outcome->isUnmatched())->toBeTrue();
    });

    it('matches on legal name', function () {
        $group = Group::factory()->newcrm()->create();

        $matchingOrg = Organisation::factory()->ownedByBrokerGroup($group)->company()->create([
            'abn' => null,
            'acn' => null,
            'legal_name' => 'Acme Pty Ltd',
            'business_name' => null,
        ]);

        $business = Business::factory()->withApplication()->create([
            'abn_number' => null,
            'acn_number' => null,
            'business_legal_name' => 'Acme Pty Ltd',
            'registered_business_name' => null,
        ]);

        $outcome = app(FindMatchingOrganisationForBusiness::class)->__invoke($business, $group->organisations);

        expect($outcome->isMatched())->toBeTrue()
            ->and($outcome->organisation->id)->toBe($matchingOrg->id);
    });

    it('matches on business name', function () {
        $group = Group::factory()->newcrm()->create();

        $matchingOrg = Organisation::factory()->ownedByBrokerGroup($group)->company()->create([
            'abn' => null,
            'acn' => null,
            'legal_name' => null,
            'business_name' => 'Acme Trading',
        ]);

        $business = Business::factory()->withApplication()->create([
            'abn_number' => null,
            'acn_number' => null,
            'business_legal_name' => null,
            'registered_business_name' => 'Acme Trading',
        ]);

        $outcome = app(FindMatchingOrganisationForBusiness::class)->__invoke($business, $group->organisations);

        expect($outcome->isMatched())->toBeTrue()
            ->and($outcome->organisation->id)->toBe($matchingOrg->id);
    });

    it('selects highest scorer when multiple name-matched candidates exist', function () {
        $group = Group::factory()->newcrm()->create();

        // ABN + legal name match: score 3 + 2 = 5
        $winner = Organisation::factory()->ownedByBrokerGroup($group)->company()->create([
            'abn' => '12345678901',
            'acn' => null,
            'legal_name' => 'Acme Pty Ltd',
            'business_name' => null,
        ]);

        // Legal name only: score 2
        Organisation::factory()->ownedByBrokerGroup($group)->company()->create([
            'abn' => null,
            'acn' => null,
            'legal_name' => 'Acme Pty Ltd',
            'business_name' => null,
        ]);

        $business = Business::factory()->withApplication()->create([
            'abn_number' => '12345678901',
            'acn_number' => null,
            'business_legal_name' => 'Acme Pty Ltd',
            'registered_business_name' => null,
        ]);

        $outcome = app(FindMatchingOrganisationForBusiness::class)->__invoke($business, $group->organisations);

        expect($outcome->isMatched())->toBeTrue()
            ->and($outcome->organisation->id)->toBe($winner->id);
    });

    it('is ambiguous when multiple organisations tie at highest score', function () {
        $group = Group::factory()->newcrm()->create();

        $org1 = Organisation::factory()->ownedByBrokerGroup($group)->company()->create([
            'abn' => null,
            'acn' => null,
            'legal_name' => 'Acme Pty Ltd',
            'business_name' => null,
        ]);

        $org2 = Organisation::factory()->ownedByBrokerGroup($group)->company()->create([
            'abn' => null,
            'acn' => null,
            'legal_name' => 'Acme Pty Ltd',
            'business_name' => null,
        ]);

        $business = Business::factory()->withApplication()->create([
            'abn_number' => null,
            'acn_number' => null,
            'business_legal_name' => 'Acme Pty Ltd',
            'registered_business_name' => null,
        ]);

        $outcome = app(FindMatchingOrganisationForBusiness::class)->__invoke($business, $group->organisations);

        expect($outcome->isAmbiguous())->toBeTrue()
            ->and($outcome->candidates->pluck('id')->sort()->values())
            ->toEqual(collect([$org1->id, $org2->id])->sort()->values());
    });

    it('ignores zero-score candidates (name only on one side does not count)', function () {
        $group = Group::factory()->newcrm()->create();

        // Organisation has a legal name but business does not provide it — no score
        Organisation::factory()->ownedByBrokerGroup($group)->company()->create([
            'abn' => null,
            'acn' => null,
            'legal_name' => 'Some Other Company',
            'business_name' => null,
        ]);

        $business = Business::factory()->withApplication()->create([
            'abn_number' => null,
            'acn_number' => null,
            'business_legal_name' => 'Acme Pty Ltd',  // different name — no match
            'registered_business_name' => null,
        ]);

        $outcome = app(FindMatchingOrganisationForBusiness::class)->__invoke($business, $group->organisations);

        expect($outcome->isUnmatched())->toBeTrue();
    });

    it('does not match organisations from other groups', function () {
        $group = Group::factory()->newcrm()->create();
        $otherGroup = Group::factory()->newcrm()->create();

        Organisation::factory()->ownedByBrokerGroup($otherGroup)->company()->create([
            'abn' => '12345678901',
            'legal_name' => null,
            'business_name' => null,
        ]);

        $business = Business::factory()->withApplication()->create([
            'abn_number' => '12345678901',
            'acn_number' => null,
            'business_legal_name' => null,
            'registered_business_name' => null,
        ]);

        $outcome = app(FindMatchingOrganisationForBusiness::class)->__invoke($business, $group->organisations);

        expect($outcome->isUnmatched())->toBeTrue();
    });
});
