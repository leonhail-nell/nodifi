<?php

namespace Tests\Unit\Lenders\Pepper\Mapping\Commercial;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicant;
use App\Lenders\Integrations\Pepper\Enum\Commercial\ApplicantType;
use App\Lenders\Integrations\Pepper\Enum\Commercial\RelationshipType;
use App\Models\Application\Application;
use Database\Seeders\Tests\PepperCommercialApplicationTestSeeder;
use Database\Seeders\Tests\PepperCommercialSoleTraderApplicationTestSeeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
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
        $this->seed(PepperCommercialSoleTraderApplicationTestSeeder::class);

        $this->application = Application::firstWhere('guid', PepperCommercialApplicationTestSeeder::APPLICATION_SECURED);
    }

    /** @test */
    public function it_correctly_maps_additional_applicants_individual_business(): void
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
    public function it_correctly_maps_additional_applicants_individual_person(): void
    {
        $application = Application::firstWhere('guid', PepperCommercialSoleTraderApplicationTestSeeder::APPLICATION_SECURED);

        $details = AdditionalApplicant::fromPerson($application->primaryApplicant());

        EnumAssertions::assertSameEnum(ApplicantType::individual(), $details->applicantType);

        $this->assertSame(RelationshipType::proprietor->value, $details->relationshipType->value);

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

    /** @test */
    public function it_correctly_sets_related_applicants_person(): void
    {
        $application = Application::firstWhere('guid', PepperCommercialSoleTraderApplicationTestSeeder::APPLICATION_SECURED);

        $details = AdditionalApplicant::fromPerson($application->primaryApplicant());

        $this->assertSame(1, count($relatedApplicants = $details->toArray()['relatedApplicants']));
        $this->assertTrue(Str::contains($relatedApplicants[0], '-incomes-'));
        $this->assertSame($application->primaryApplicant()->currentIncome()->external_identifier, $relatedApplicants[0]);
    }

    /** @test */
    public function it_correctly_sets_related_applicants_business(): void
    {
        $details = AdditionalApplicant::fromPart($this->application->primaryBusiness()->childParts->first());

        $this->assertSame(1, count($relatedApplicants = $details->toArray()['relatedApplicants']));
        $this->assertTrue(Str::contains($relatedApplicants[0], '-businesses-'));
        $this->assertSame($this->application->primaryBusiness()->application->primaryBusiness()->external_identifier, $relatedApplicants[0]);
    }
}
