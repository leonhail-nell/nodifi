<?php

declare(strict_types=1);

use App\Enums\Applications\ProductType;
use App\Enums\ReferralType;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\PartnerPortal\Referrals\Data\Responses\ReferralData;
use App\PartnerPortal\Referrals\Http\Controllers\CreateCoPilotController;

use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('PartnerPortals');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->principal = $this->resolveActor('group_app_manager');

    $this->referralHub = ReferralHub::factory()
        ->supportsCoPilots()
        ->for($this->principal->defaultGroup)
        ->create([
            'trigger_assister_submission' => true,
        ]);
});

describe(CreateCoPilotController::class, function () {
    it('authenticates the endpoint', function () {
        postJson(route('api.v2.partner-portal.referrals.co-pilot.store'))
            ->assertUnauthorized();
    });

    it('allows the user to create a sole trader co-pilot', function () {
        postJson(
            route('api.v2.partner-portal.referrals.co-pilot.store'),
            [
                'applicantType' => ApplicantType::person()->value,
                'productType' => ProductType::ChattelMortgageSSA->value,
                'firstName' => 'John',
                'lastName' => 'Doe',
            ],
            $this->authenticateAs($this->actor)
        )
            ->assertCreated()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(ReferralData::class)
                ->and($response->json())
                ->submittedTo->id->toBe($this->referralHub->id)
                ->submittedBy->id->toBe($this->actor->id)
                ->proposedLoanAmount->toBeNull()
                ->status->toBe(ApplicationStatus::draft()->value)
                ->referralType->toBe(ReferralType::CoPilot->value)
                ->isForBusiness->toBeTrue()
                ->client->firstName->toBe('John')
                ->client->lastName->toBe('Doe')
            );
    });

    it('allows the user to create a secured commercial entity co-pilot', function () {
        postJson(
            route('api.v2.partner-portal.referrals.co-pilot.store'),
            [
                'applicantType' => ApplicantType::business()->value,
                'productType' => ProductType::ChattelMortgageSSA->value,
                'legalEntityName' => 'Test Company',
            ],
            $this->authenticateAs($this->actor)
        )
            ->assertCreated()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(ReferralData::class)
                ->and($response->json())
                ->submittedTo->id->toBe($this->referralHub->id)
                ->submittedBy->id->toBe($this->actor->id)
                ->proposedLoanAmount->toBeNull()
                ->status->toBe(ApplicationStatus::draft()->value)
                ->referralType->toBe(ReferralType::CoPilot->value)
                ->isForBusiness->toBeTrue()
                ->client->fullName->toBe('Test Company')
            );
    });

    it('will show validation errors', function () {
        postJson(
            route('api.v2.partner-portal.referrals.co-pilot.store'),
            [
                'applicantType' => 'invalid',
                'productType' => ProductType::InsurancePremiumFunding->value,
            ],
            $this->authenticateAs($this->actor)
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'applicantType',
                'productType',
            ]);
    });

    it('will show validation errors for corporate entity if missing legal entity name', function () {
        postJson(
            route('api.v2.partner-portal.referrals.co-pilot.store'),
            [
                'applicantType' => ApplicantType::business()->value,
                'productType' => ProductType::ChattelMortgageSSA->value,
                'legalEntityName' => '',
            ],
            $this->authenticateAs($this->actor)
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'legalEntityName',
            ]);
    });

    it('will show validation errors for sole trader if missing first and last name', function () {
        postJson(
            route('api.v2.partner-portal.referrals.co-pilot.store'),
            [
                'applicantType' => ApplicantType::person()->value,
                'productType' => ProductType::ChattelMortgageSSA->value,
                'firstName' => '',
                'lastName' => '',
            ],
            $this->authenticateAs($this->actor)
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'firstName',
                'lastName',
            ]);
    });
});
