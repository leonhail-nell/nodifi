<?php

declare(strict_types=1);

use App\Enablement\Enums\CoPilotStatus;
use App\Enums\Applications\ProductType;
use App\Enums\ReferralType;
use App\Models\Application\Application;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\AppLoanType;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('returns an application structure', function () {
    $application = Application::factory()->commercialEntity()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'ownerUsername' => 'testing.user',
            'ownerName' => 'testing.user',
            'type' => (string) AppLoanType::commercialAsset(),
            'applicationType' => (string) ApplicationType::commercialCompany(),
            'applicantType' => (string) ApplicantType::business(),
            'isCommercial' => true,
            'referralType' => ReferralType::CoPilot->value,
            'status' => (string) ApplicationStatus::draft(),
            'stage' => (string) ApplicationStage::active(),
        ]);
});

it('returns correct co-pilot referral flag when actor is not the referrer', function () {
    $application = Application::factory()->coPilotApplication()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'ownerUsername' => 'testing.user',
            'ownerName' => 'testing.user',
            'type' => (string) AppLoanType::commercialAsset(),
            'applicationType' => (string) ApplicationType::commercialCompany(),
            'applicantType' => (string) ApplicantType::business(),
            'isCommercial' => true,
            'isCoPilot' => true,
            'referralType' => ReferralType::CoPilot->value,
            'status' => (string) ApplicationStatus::draft(),
            'stage' => (string) ApplicationStage::active(),
            'applicationUserContext' => [
                'isCoPilotReferredBy' => false,
                'isEditApplicationDisabled' => false,
            ],
        ]);
});

it('returns correct co-pilot referral flag when actor is the referrer for the application', function () {
    $application = Application::factory()->coPilotApplication()->create([
        'owner_user_id' => $this->resolveActor('user'),
    ]);
    $actor = $application->referredBy;

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'ownerUsername' => 'testing.user',
            'ownerName' => 'testing.user',
            'type' => (string) AppLoanType::commercialAsset(),
            'applicationType' => (string) ApplicationType::commercialCompany(),
            'applicantType' => (string) ApplicantType::business(),
            'isCommercial' => true,
            'isCoPilot' => true,
            'locked' => false,
            'referralType' => ReferralType::CoPilot->value,
            'status' => (string) ApplicationStatus::draft(),
            'stage' => (string) ApplicationStage::active(),
            'coPilotStatus' => CoPilotStatus::NotSubmitted->value,
            'applicationUserContext' => [
                'isCoPilotReferredBy' => true,
                'isEditApplicationDisabled' => false,
            ],
        ]);
});

it('returns correct flags set when actor is the referrer for a locked application', function () {
    $application = Application::factory()->coPilotApplication()->review()->create([
        'owner_user_id' => $this->resolveActor('user'),
        'locked' => true,
    ]);
    $actor = $application->referredBy;

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'ownerUsername' => 'testing.user',
            'ownerName' => 'testing.user',
            'type' => (string) AppLoanType::commercialAsset(),
            'applicationType' => (string) ApplicationType::commercialCompany(),
            'applicantType' => (string) ApplicantType::business(),
            'isCommercial' => true,
            'isCoPilot' => true,
            'locked' => true,
            'referralType' => ReferralType::CoPilot->value,
            'status' => ApplicationStatus::review()->value,
            'coPilotStatus' => CoPilotStatus::Submitted->value,
            'applicationUserContext' => [
                'isCoPilotReferredBy' => true,
                'isEditApplicationDisabled' => true,
            ],
        ]);
});

it('resolves the product type', function () {
    $application = Application::factory()->commercialEntity()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->loan->update([
        'product_type' => ProductType::InsurancePremiumFunding,
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'productType' => ProductType::InsurancePremiumFunding->value,
        ]);
});

it('resolves the product type when not set', function () {
    $application = Application::factory()->commercialEntity()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->loan->update([
        'product_type' => null,
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'productType' => ProductType::ChattelMortgageSSA->value,
        ]);
});

it('resolves the product type when not valid', function () {
    $application = Application::factory()->withLoan()->commercialLending()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->loan->update([
        'product_type' => null,
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.show', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'productType' => null,
        ]);
});
