<?php

namespace Tests\Unit\Lenders\Pepper\Mapping;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\AdditionalIndividualApplicant;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\PrimaryIndividualApplicant;
use App\Lenders\Integrations\Pepper\Enum\RelationshipWithPrimaryIndividualApplicant;
use App\Models\Application\Application;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Pepper
 * @group Lenders-Pepper-Mapping
 */
final class ApplicantTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SubmittableConsumerApplicationsTestSeeder::class);

        $this->application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PEPPER);
    }

    /** @test */
    public function it_does_not_include_country_if_primary_applicant_country_is_aus(): void
    {
        $applicant = PrimaryIndividualApplicant::fromModel(
            $this->application->people->first->isPrimaryApplicant()
        );

        $this->assertArrayNotHasKey('country', $applicant->toArray());
    }

    /** @test */
    public function it_does_not_include_country_if_primary_applicant_country_is_not_aus(): void
    {
        $applicant = $this->application->people->first->isPrimaryApplicant();
        $applicant->primary_country_of_citizenship = 'New Zealand';

        $applicant = PrimaryIndividualApplicant::fromModel($applicant);

        tap($applicant->toArray(), function (array $applicant) {
            $this->assertArrayHasKey('country', $applicant);
            $this->assertSame('NZL', $applicant['country']);
        });
    }

    /** @test */
    public function it_does_not_include_country_if_secondary_applicant_country_is_aus(): void
    {
        $applicant = AdditionalIndividualApplicant::fromModel(
            $this->application->people->first->isNonPrimaryApplicant()
        );

        $this->assertArrayNotHasKey('country', $applicant->toArray());
    }

    /** @test */
    public function it_does_not_include_country_if_non_primary_applicant_country_is_not_aus(): void
    {
        $applicant = $this->application->people->first->isNonPrimaryApplicant();
        $applicant->primary_country_of_citizenship = 'New Zealand';

        $applicant = AdditionalIndividualApplicant::fromModel($applicant);

        tap($applicant->toArray(), function (array $applicant) {
            $this->assertArrayHasKey('country', $applicant);
            $this->assertSame('NZL', $applicant['country']);
        });
    }

    /** @test */
    public function it_does_not_include_passport_if_passport_is_not_present(): void
    {
        $applicant = $this->application->people->first->isPrimaryApplicant();
        $applicant->update([
            'passport_expiry' => null,
            'passport_number' => null,
            'passport_country_of_issue' => null,
        ]);

        $this->assertNull(PrimaryIndividualApplicant::fromModel($applicant)->passport);
    }

    /** @test */
    public function it_does_not_include_drivers_licence_if_drivers_licence_is_not_present(): void
    {
        $applicant = $this->application->people->first->isPrimaryApplicant();
        $applicant->update([
            'drivers_licence_state' => null,
            'drivers_licence_expiry' => null,
            'drivers_licence_number' => null,
        ]);

        $this->assertNull(PrimaryIndividualApplicant::fromModel($applicant)->driversLicence);
    }

    /** @test */
    public function it_does_not_include_passport_if_passport_is_not_present_additional_applicant(): void
    {
        $applicant = $this->application->people->first->isNonPrimaryApplicant();
        $applicant->update([
            'passport_expiry' => null,
            'passport_number' => null,
            'passport_country_of_issue' => null,
        ]);

        $this->assertNull(AdditionalIndividualApplicant::fromModel($applicant)->passport);
    }

    /** @test */
    public function it_does_not_include_drivers_licence_if_drivers_licence_is_not_present_additional_applicant(): void
    {
        $applicant = $this->application->people->first->isNonPrimaryApplicant();
        $applicant->update([
            'drivers_licence_state' => null,
            'drivers_licence_expiry' => null,
            'drivers_licence_number' => null,
        ]);

        $this->assertNull(AdditionalIndividualApplicant::fromModel($applicant)->driversLicence);
    }

    /**
     * @test
     *
     * @dataProvider relationshipProvider
     */
    public function it_correctly_maps_relationship_with_primary_applicant_for_additional_applicant(
        callable $relationshipEnum,
        string $relationship
    ) {
        $applicant = $this->application->people->first->isNonPrimaryApplicant();
        $applicant->update([
            'lender_pepper_relationship' => $relationship,
        ]);

        EnumAssertions::assertSameEnum(
            $relationshipEnum(),
            AdditionalIndividualApplicant::fromModel($applicant)->relationshipWithprimaryIndividualApplicant
        );
    }

    public function relationshipProvider(): iterable
    {
        yield 'De Facto' => [
            fn () => RelationshipWithPrimaryIndividualApplicant::deFacto(),
            'Defacto',
        ];

        yield 'Spouse' => [
            fn () => RelationshipWithPrimaryIndividualApplicant::spouse(),
            'Spouse',
        ];
    }
}
