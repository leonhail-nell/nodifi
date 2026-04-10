<?php

declare(strict_types=1);

use App\Enums\ClientApi\Scope;
use App\Enums\RequestHeader;
use App\IntroducerApi\Http\Controllers\GetIntroducerReferralController;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\User;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetIntroducerReferralController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('introducer.referrals.show', [
            'referral' => Application::factory()->create()->guid,
        ]))
            ->assertUnauthorized();
    });

    it('rejects an authenticated user using a client token without the correct scope', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: []);

        $introducerGroup = Group::factory()->introducer()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($introducerGroup)->create([
            'email' => 'introducer@nodifi.test',
            'default_group_id' => $introducerGroup->id,
        ]);

        getJson(
            uri: route('introducer.referrals.show', [
                'referral' => Application::factory()->create([
                    'referred_by_id' => $user->id,
                ])->guid,
            ]),
            headers: [
                RequestHeader::NodifiGroupId->value => $introducerGroup->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ]
        )->assertForbidden();
    });

    it('rejects an authenticated user with the correct scope if not referrer of application', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            Scope::SubmitReferral->value,
        ]);

        $introducerGroup = Group::factory()->introducer()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($introducerGroup)->create([
            'email' => 'introducer@nodifi.test',
            'default_group_id' => $introducerGroup->id,
        ]);

        getJson(
            uri: route('introducer.referrals.show', [
                'referral' => Application::factory()->create()->guid,
            ]),
            headers: [
                RequestHeader::NodifiGroupId->value => $introducerGroup->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ]
        )->assertForbidden();
    });

    it('allows an authenticated user with the correct scope to see status of their referral', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: [
            Scope::SubmitReferral->value,
        ]);

        $introducerGroup = Group::factory()->introducer()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($introducerGroup)->create([
            'email' => 'introducer@nodifi.test',
            'default_group_id' => $introducerGroup->id,
        ]);

        $application = Application::factory()->approved()->owned()->create([
            'guid' => '21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98',
            'referred_by_id' => $user->id,
        ]);

        getJson(
            uri: route('introducer.referrals.show', [
                'referral' => $application->guid,
            ]),
            headers: [
                RequestHeader::NodifiGroupId->value => $introducerGroup->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ])
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', fn (AssertableJson $json) => $json
                    ->where('guid', '21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98')
                    ->where('status', ApplicationStatus::approved()->label)
                    ->where('stage', ApplicationStage::new()->label)
                    ->has('broker', fn (AssertableJson $json) => $json
                        ->where('name', $application->owner?->name)
                        ->where('email', $application->owner?->email)
                        ->where('phone', $application->owner?->phone)
                    )
                    ->etc()
                )
            );
    });
});
