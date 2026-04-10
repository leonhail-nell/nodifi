<?php

declare(strict_types=1);

use App\Enums\ClientApi\Scope;
use App\Enums\ReferralHubs\ReferralLoanType;
use App\Enums\RequestHeader;
use App\Enums\YesNo;
use App\IntroducerApi\Http\Controllers\CreateIntroducerReferralController;
use App\Leads\Enum\State;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LoanType;
use App\User;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(CreateIntroducerReferralController::class, function () {
    it('authenticates the endpoint', function () {
        postJson(route('introducer.referrals.create'))->assertUnauthorized();
    });

    it('rejects an authenticated client without the correct scope', function () {
        Passport::actingAsClient(client: $client = test()->createClient(), scopes: []);

        $introducerGroup = Group::factory()->introducer()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($introducerGroup)->create([
            'email' => 'introducer@nodifi.test',
            'default_group_id' => $introducerGroup->id,
        ]);

        postJson(
            uri: route('introducer.referrals.create'),
            data: [],
            headers: [
                RequestHeader::NodifiGroupId->value => $introducerGroup->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ]
        )
            ->assertForbidden();
    });

    it('shows validation errors if provided details are not valid', function () {
        /** @var \App\Models\Passport\Client */
        $client = test()->createClient();

        Passport::actingAsClient(client: $client, scopes: [
            Scope::SubmitReferral->value,
        ]);

        $introducerGroup = Group::factory()->introducer()->hasAttached($client)->create();
        $user = User::factory()->active()->hasAttached($introducerGroup)->create([
            'email' => 'introducer@nodifi.test',
            'default_group_id' => $introducerGroup->id,
        ]);

        postJson(
            uri: route('introducer.referrals.create'),
            data: [
                'referralLoanType' => null,
                'firstName' => 'B',
                'lastName' => 'W',
                'email' => '',
                'mobile' => '041234',
                'state' => 'South Aussie',
                'amount' => -5,
            ],
            headers: [
                RequestHeader::NodifiGroupId->value => $introducerGroup->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ]
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'referralLoanType',
                'firstName',
                'lastName',
                'email',
                'mobile',
                'state',
            ]);
    });

    it('rejects a referral when the introducer group has no destination group configured', function () {
        /** @var \App\Models\Passport\Client */
        $client = test()->createClient();

        Passport::actingAsClient(client: $client, scopes: [
            Scope::SubmitReferral->value,
        ]);

        $introducerGroup = Group::factory()->hasAttached($client)->create([
            'destination_group_id' => null,
        ]);
        $user = User::factory()->active()->hasAttached($introducerGroup)->create([
            'email' => 'introducer@nodifi.test',
            'default_group_id' => $introducerGroup->id,
        ]);

        postJson(
            uri: route('introducer.referrals.create'),
            data: [
                'referralLoanType' => ReferralLoanType::CommercialAsset->value,
                'firstName' => 'Bruce',
                'lastName' => 'Wayne',
                'email' => 'bruce@wayne.com',
                'mobile' => '0412345678',
                'state' => State::NSW->value,
                'amount' => 10000,
            ],
            headers: [
                RequestHeader::NodifiGroupId->value => $introducerGroup->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ]
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('group');
    });

    it('allows the submission of an introducer referral', function () {
        /** @var \App\Models\Passport\Client */
        $client = test()->createClient();

        Passport::actingAsClient(client: $client, scopes: [
            Scope::SubmitReferral->value,
        ]);

        $introducerGroup = Group::factory()->introducer()->hasAttached($client)->create();
        $destinationGroup = $introducerGroup->destinationGroup;
        $user = User::factory()->active()->hasAttached($introducerGroup)->create([
            'email' => 'introducer@nodifi.test',
            'default_group_id' => $introducerGroup->id,
        ]);

        User::factory()
            ->groupAppManager()->active()
            ->hasAttached($destinationGroup)
            ->create([
                'default_group_id' => $destinationGroup->id,
            ]);

        postJson(
            uri: route('introducer.referrals.create'),
            data: [
                'referralLoanType' => ReferralLoanType::CommercialAsset->value,
                'firstName' => 'Bruce',
                'lastName' => 'Wayne',
                'email' => 'bruce@wayne.com',
                'mobile' => '0412345678',
                'state' => State::NSW->value,
                'amount' => 10000,
            ],
            headers: [
                RequestHeader::NodifiGroupId->value => $introducerGroup->id,
                RequestHeader::NodifiUserId->value => $user->id,
            ]
        )
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', fn (AssertableJson $json) => $json
                    ->whereType('guid', 'string')
                    ->where('status', ApplicationStatus::new()->value)
                    ->where('stage', ApplicationStage::new()->value)
                    ->has('broker', fn (AssertableJson $json) => $json
                        ->whereType('name', 'string')
                        ->whereType('email', 'string')
                        ->etc()
                    )
                    ->etc()
                )
            );

        expect(Application::latest()->first()->lead)
            ->form->toBe(Form::introducerPortalTickFlick())
            ->loan_type->toBe(LoanType::assetFinance()->value)
            ->person_1_first_name->toBe('Bruce')
            ->person_1_last_name->toBe('Wayne')
            ->person_1_email->toBe('bruce@wayne.com')
            ->person_1_mobile->toBe('0412345678')
            ->person_1_address_1_state->toBe(State::NSW->value)
            ->purchase_1_purchase_price->toBe(10_000.0)
            ->finance_for_business_purposes->toBe(YesNo::Yes->value);
    });
});
