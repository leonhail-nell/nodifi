<?php

namespace Tests\Unit\Lenders\Pepper\Mapping;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicant;
use App\Lenders\Integrations\Pepper\Enum\Commercial\ApplicantType;
use App\Lenders\Integrations\Pepper\Enum\Commercial\RelationshipType;
use App\Models\Application\Application;
use Database\Seeders\Tests\PepperCommercialApplicationTestSeeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Pepper
 * @group Lenders-Pepper-Mapping
 */
final class AdditionalApplicantTest extends TenantedTestCase
{
    use MatchesSnapshots;

    protected Application $application;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2022-11-01');

        $this->seed(PepperCommercialApplicationTestSeeder::class);

        $this->application = Application::firstWhere('guid', PepperCommercialApplicationTestSeeder::APPLICATION_SECURED);
    }

    /** @test */
    public function it_correctly_maps_additional_applicants_individual(): void
    {
        $details = AdditionalApplicant::fromPart($this->application->primaryBusiness()->childParts->first());

        EnumAssertions::assertSameEnum(ApplicantType::individual(), $details->applicantType);

        $this->assertSame(RelationshipType::guarantor->value, $details->relationshipType->value);

        $this->assertMatchesJsonSnapshot(
            Arr::except(
                $details->toArray(),
                [
                    'addresses.currentAddress.addressId', 'applicantAssets.0.applicantAssetId',
                    'applicantId', 'liabilities.0.liabilityId', 'personalDetails.applicantId',
                    'relatedApplicants',
                ]
            )
        );
    }

    /** @test */
    public function it_correctly_maps_additional_applicants_entity(): void
    {
        $details = AdditionalApplicant::fromPart($this->application->primaryBusiness()->childParts->last());

        EnumAssertions::assertSameEnum(ApplicantType::entity(), $details->applicantType);

        $this->assertSame(RelationshipType::trustee->value, $details->relationshipType->value);

        $this->assertMatchesJsonSnapshot(
            Arr::except(
                $details->toArray(),
                [
                    'addresses.tradingAddress.addressId', 'applicantAssets.0.applicantAssetId',
                    'applicantId', 'liabilities.0.liabilityId', 'personalDetails.applicantId',
                    'relatedApplicants',
                ]
            )
        );
    }
}
