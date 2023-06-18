<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Individual\Licence;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Licence;
use App\Lenders\Integrations\FinanceOne\Enum\LicenceClass;
use App\Lenders\Integrations\FinanceOne\Enum\LicenceType;
use Illuminate\Support\Arr;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
final class LicenceTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_licence()
    {
        $licence = Licence::fromPerson($this->application->primaryApplicant())->toArray();

        $this->assertMatchesJsonSnapshot(
            Arr::except(
                $licence,
                ['marineLicences']
            )
        );
    }

    /** @test */
    public function it_includes_special_restrictions_details_if_has_special_restrictions()
    {
        $this->application->primaryApplicant()->update([
            'lender' => [
                'financeOne' => [
                    'driversLicenceSpecialRestrictionDetails' => 'A brief detail',
                    'driversLicenceHasSpecialRestriction' => true,
                    'driversLicenceClass' => LicenceClass::personalWatercraft(),
                    'driversLicenceType' => LicenceType::learner(),
                    'otherHasCircumstancesChanging' => false,
                    'otherChangeInformation' => 'Sample details',
                    'creditHistory' => 'A brief history',
                    'isExistingClient' => false,
                ],
            ],
        ]);

        $licence = Licence::fromPerson($this->application->primaryApplicant())->toArray();

        $this->assertTrue($licence['hasSpecialRestrictions']);
        $this->assertArrayHasKey('specialRestrictionsDetails', $licence);
    }

    /** @test */
    public function it_excludes_special_restrictions_details_if_has_no_special_restrictions()
    {
        $this->application->primaryApplicant()->update([
            'lender' => [
                'financeOne' => [
                    'driversLicenceSpecialRestrictionDetails' => 'A brief detail',
                    'driversLicenceHasSpecialRestriction' => false,
                    'driversLicenceClass' => LicenceClass::personalWatercraft(),
                    'driversLicenceType' => LicenceType::learner(),
                    'otherHasCircumstancesChanging' => false,
                    'otherChangeInformation' => 'Sample details',
                    'creditHistory' => 'A brief history',
                    'isExistingClient' => false,
                ],
            ],
        ]);

        $licence = Licence::fromPerson($this->application->primaryApplicant())->toArray();

        $this->assertFalse($licence['hasSpecialRestrictions']);
        $this->assertArrayNotHasKey('specialRestrictionsDetails', $licence);
    }
}
