<?php

declare(strict_types=1);

use App\Enums\ClientApi\Scope;
use App\Enums\ReferralHubs\ReferralLoanType;
use App\Enums\YesNo;
use App\Leads\Enum\State;
use App\Models\Application\Application;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LoanType;
use App\ReferralHubs\Http\Controllers\CreateReferralController;
use App\User;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(CreateReferralController::class, function () {
    it('authenticates the endpoint', function () {
        postJson(route('client.referrals.create'))->assertUnauthorized();
    });

    it('rejects an authenticated user personal access token without the correct scope', function () {
        postJson(route('client.referrals.create'), headers: $this->authenticateAsPat($this->resolveActor('user')))
            ->assertForbidden();
    });

    it('throws an exception if the authenticated user with the correct scope has no default group set', function () {
        postJson(route('client.referrals.create'), [
            'referral_hub_id' => ReferralHub::factory()->create()->id,
            'referral_loan_type' => ReferralLoanType::CommercialAsset->value,
            'first_name' => 'Bruce',
            'last_name' => 'Wayne',
            'email' => 'bruce@wayne.com',
            'mobile' => '0412345678',
            'state' => State::NSW->value,
            'amount' => 10000,
        ], $this->authenticateAsPat(User::factory()->create(), scopes: Scope::SubmitReferral))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('default_group_id');
    });

    it('throws validation error if selected hub is does not have active agreement with users group', function () {
        postJson(route('client.referrals.create'), [
            'referral_hub_id' => ReferralHub::factory()->create()->id,
            'referral_loan_type' => ReferralLoanType::CommercialAsset->value,
            'first_name' => 'Bruce',
            'last_name' => 'Wayne',
            'email' => 'bruce@wayne.com',
            'mobile' => '0412345678',
            'state' => State::NSW->value,
            'amount' => 10000,
        ], $this->authenticateAsPat($this->resolveActor('user'), scopes: Scope::SubmitReferral))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('referral_hub_id');
    });

    it('shows other validation errors if provided details are not valid', function () {
        postJson(route('client.referrals.create'), [
            'referral_hub_id' => ReferralHub::factory()->create()->id,
            'referral_loan_type' => null,
            'first_name' => 'B',
            'last_name' => 'W',
            'email' => '',
            'mobile' => '041234',
            'state' => 'South Aussie',
            'amount' => -5,
        ], $this->authenticateAsPat($this->resolveActor('user'), scopes: Scope::SubmitReferral))
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'referral_loan_type',
                'first_name',
                'last_name',
                'email',
                'mobile',
                'state',
            ]);
    });

    it('allows the submission of an AFX referral', function () {
        $hub = ReferralHub::factory()
            ->create();

        User::factory()
            ->groupAppManager()
            ->hasAttached($hub->group)
            ->create([
                'default_group_id' => $hub->group_id,
            ]);

        ReferralHubAgreement::factory()->create([
            'referral_hub_id' => $hub->id,
            'group_id' => ($user = $this->resolveActor('user'))->default_group_id,
        ]);

        postJson(route('client.referrals.create'), [
            'referral_hub_id' => $hub->id,
            'referral_loan_type' => ReferralLoanType::CommercialAsset->value,
            'first_name' => 'Bruce',
            'last_name' => 'Wayne',
            'email' => 'bruce@wayne.com',
            'mobile' => '0412345678',
            'state' => State::NSW->value,
            'amount' => 10000,
        ], $this->authenticateAsPat($user, scopes: Scope::SubmitReferral))
            ->assertCreated()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))
                ->guid->not->toBeNull()
                ->hub_id->toBe($hub->id)
                ->status->toBe(ApplicationStatus::draft()->value)
                ->stage->toBe(ApplicationStage::active()->value)
            );

        expect(Application::latest()->first()->lead)
            ->form->toBe(Form::afxTickFlick())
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
