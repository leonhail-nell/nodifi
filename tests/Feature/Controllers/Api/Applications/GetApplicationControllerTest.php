<?php

declare(strict_types=1);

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
