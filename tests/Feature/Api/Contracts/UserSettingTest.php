<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\UserSetting;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
)->group('Contract');

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('can list user setting resource', function (): void {
    UserSetting::factory()->times(20)->create();

    $this
        ->withResourceType('user-settings')
        ->doSearch()
        ->assertOk()
        ->assertJsonSchema('schemas/user-setting.index.json');
});

it('can show user setting resource', function (): void {
    /** @var \App\Models\Application\UserSetting */
    $userSetting = UserSetting::factory()->create();

    $this
        ->withResourceType('user-settings')
        ->doRead($userSetting->getKey())
        ->assertOk()
        ->assertFetchedOne($userSetting)
        ->assertJsonSchema('schemas/user-setting.show.json');
});

it('set valid field enum values', function (array $fieldAndValue): void {
    /** @var \App\Models\Application\UserSetting */
    $userSetting = UserSetting::factory()->create($fieldAndValue);

    $this
        ->withResourceType('user-settings')
        ->doRead($userSetting->getKey())
        ->assertOk()
        ->assertFetchedOne($userSetting)
        ->assertJsonSchema('schemas/user-setting.show.json');
})->with('userSettingFieldDataProvider');

dataset('userSettingFieldDataProvider', function () {
    yield 'bid active' => [['bid' => 1]];

    yield 'bid in-active' => [['bid' => 0]];

    yield 'bid null' => [['bid' => null]];

    yield 'b2b active' => [['b2b' => 1]];

    yield 'b2b in-active' => [['b2b' => 0]];

    yield 'b2b null' => [['b2b' => null]];

    yield 'assister active' => [['assister' => 1]];

    yield 'assister in-active' => [['assister' => 0]];

    yield 'assister null' => [['assister' => null]];

    yield 'locked_rate active' => [['locked_rate' => 1]];

    yield 'locked_rate in-active' => [['locked_rate' => 0]];

    yield 'locked_rate null' => [['locked_rate' => null]];

    yield 'can_submit_app_own active' => [['can_submit_app_own' => 1]];

    yield 'can_submit_app_own in-active' => [['can_submit_app_own' => 0]];

    yield 'can_submit_app_others active' => [['can_submit_app_others' => 1]];

    yield 'can_submit_app_others in-active' => [['can_submit_app_others' => 0]];

    yield 'can_select_app_owner_own active' => [['can_select_app_owner_own' => 1]];

    yield 'can_select_app_owner_own in-active' => [['can_select_app_owner_own' => 0]];

    yield 'can_select_app_owner_others active' => [['can_select_app_owner_others' => 1]];

    yield 'can_select_app_owner_others in-active' => [['can_select_app_owner_others' => 0]];

    yield 'attach_to_users_on_applications_created active' => [['attach_to_users_on_applications_created' => 1]];

    yield 'attach_to_users_on_applications_created in-active' => [['attach_to_users_on_applications_created' => 0]];

    yield 'attach_to_users_on_applications_updated active' => [['attach_to_users_on_applications_updated' => 1]];

    yield 'attach_to_users_on_applications_updated in-active' => [['attach_to_users_on_applications_updated' => 0]];

    yield 'can_select_application active' => [['can_select_application' => 1]];

    yield 'can_select_application in-active' => [['can_select_application' => 0]];

    yield 'can_select_quote active' => [['can_select_quote' => 1]];

    yield 'can_select_quote in-active' => [['can_select_quote' => 0]];

    yield 'can_select_tnf active' => [['can_select_tnf' => 1]];

    yield 'can_select_tnf in-active' => [['can_select_tnf' => 0]];

    yield 'can_select_scenario active' => [['can_select_scenario' => 1]];

    yield 'can_select_scenario in-active' => [['can_select_scenario' => 0]];

    yield 'can_select_app_consumer_asset active' => [['can_select_app_consumer_asset' => 1]];

    yield 'can_select_app_consumer_asset in-active' => [['can_select_app_consumer_asset' => 0]];

    yield 'can_select_app_consumer_personal active' => [['can_select_app_consumer_personal' => 1]];

    yield 'can_select_app_consumer_personal in-active' => [['can_select_app_consumer_personal' => 0]];

    yield 'can_select_app_commercial_asset active' => [['can_select_app_commercial_asset' => 1]];

    yield 'can_select_app_commercial_asset in-active' => [['can_select_app_commercial_asset' => 0]];

    yield 'can_select_app_commercial_funding active' => [['can_select_app_commercial_funding' => 1]];

    yield 'can_select_app_commercial_funding in-active' => [['can_select_app_commercial_funding' => 0]];

    yield 'can_select_app_inspector active' => [['can_select_app_inspector' => 1]];

    yield 'can_select_app_inspector in-active' => [['can_select_app_inspector' => 0]];

    yield 'can_select_app_inspector null' => [['can_select_app_inspector' => null]];

    yield 'can_select_credit_papers active' => [['can_select_credit_papers' => 1]];

    yield 'can_select_credit_papers in-active' => [['can_select_credit_papers' => 0]];

    yield 'can_execute_referral_hub_agreement active' => [['can_execute_referral_hub_agreement' => 1]];

    yield 'can_execute_referral_hub_agreement in-active' => [['can_execute_referral_hub_agreement' => 0]];

    yield 'asset_broker active' => [['asset_broker' => 1]];

    yield 'asset_broker in-active' => [['asset_broker' => 0]];
});
