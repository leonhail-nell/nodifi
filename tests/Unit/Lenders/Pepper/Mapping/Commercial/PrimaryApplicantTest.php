<?php

namespace Tests\Unit\Lenders\Pepper\Mapping\Commercial;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Address as CommercialAddress;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Addresses;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\PrimaryApplicant;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\PrimaryApplicant\AbnContinuity;
use App\Lenders\Integrations\Pepper\Enum\Commercial\ApplicantType;
use App\Lenders\Integrations\Pepper\Enum\IndustryType;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Income;
use Illuminate\Support\Arr;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Pepper
 * @group Lenders-PepperCommercial
 */
class PrimaryApplicantTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_maps_primary_applicant_for_a_commercial_entity()
    {
        $app = Application::factory()->commercialEntity()->create();
        $app->primaryBusiness()->update([
            'abn_number' => '89105230019',
            'acn_number' => '105230019',
            'nature_of_business' => 'Financial aggregation services',
            'lender' => [
                'pepper' => [
                    'industry' => (string) IndustryType::financialAndInsuranceServices(),
                ],
            ],
        ]);

        $applicant = PrimaryApplicant::fromApplication($app);

        $this->assertInstanceOf(AbnContinuity::class, $applicant->abnContinuity);
        $this->assertSame('Financial aggregation services', $applicant->mainBusinessActivity);
        $this->assertSame('89105230019', $applicant->abn);
        $this->assertSame('105230019', $applicant->acn);
        $this->assertNull($applicant->addresses);
        $this->assertFalse($applicant->isAbnContinuityRequired);

        EnumAssertions::assertSameEnum(IndustryType::financialAndInsuranceServices(), $applicant->industry);
        EnumAssertions::assertSameEnum(ApplicantType::entity(), $applicant->applicantType);

        $this->assertMatchesJsonSnapshot(Arr::except($applicant->toArray(), [
            'applicantId', // This changes every time and will break the snapshot
        ]));
    }

    /** @test */
    public function it_maps_registered_business_address_for_a_commercial_entity()
    {
        $app = Application::factory()->commercialEntity()->create();
        $app->primaryBusiness()->update([
            'abn_number' => '89105230019',
            'acn_number' => '105230019',
            'nature_of_business' => 'Financial aggregation services',
            'lender' => [
                'pepper' => [
                    'industry' => (string) IndustryType::financialAndInsuranceServices(),
                ],
            ],
        ]);
        $app->primaryBusiness()->addresses()->save(Address::factory()->for($app)->business()->create());

        $applicant = PrimaryApplicant::fromApplication($app);

        $this->assertInstanceOf(Addresses::class, $applicant->addresses);
        $this->assertInstanceOf(CommercialAddress::class, $applicant->addresses->tradingAddress);

        tap($applicant->addresses->tradingAddress, function (CommercialAddress $address) {
            $this->assertTrue($address->postalAddressSameAsTrading);
            $this->assertTrue($address->registeredAddressSameAsTrading);

            $this->assertSame('262 Marion Road', $address->addressLine1);
            $this->assertSame('Netley', $address->suburb);
            $this->assertSame('5037', $address->postcode);

            $this->assertTrue($address->countryCode->is('AUS'));

            EnumAssertions::assertSameEnum(State::SA(), $address->state);
        });
    }

    /** @test */
    public function it_accepts_null_abn_and_acn_for_a_commercial_applicant()
    {
        $app = Application::factory()->commercialEntity()->create();
        $app->primaryBusiness()->update([
            'abn_number' => null,
            'acn_number' => null,
        ]);

        $applicant = PrimaryApplicant::fromApplication($app);

        $this->assertNull($applicant->abn);
        $this->assertNull($applicant->acn);
    }

    /** @test */
    public function it_maps_a_primary_applicant_for_a_self_employed_person()
    {
        $app = Application::factory()->commercialIndividual()->create();
        $app->primaryApplicant()->incomes()->save(
            Income::factory([
                'abn' => '89105230019',
                'nature_of_business' => 'Financial aggregation services',
            ])->currentSelfEmployed()->for($app)->create()
        );

        $applicant = PrimaryApplicant::fromApplication($app);

        $this->assertInstanceOf(AbnContinuity::class, $applicant->abnContinuity);
        $this->assertSame('Financial aggregation services', $applicant->mainBusinessActivity);
        $this->assertSame('89105230019', $applicant->abn);
        $this->assertNull($applicant->addresses);
        $this->assertNull($applicant->acn);
        $this->assertFalse($applicant->isAbnContinuityRequired);

        EnumAssertions::assertSameEnum(IndustryType::financialAndInsuranceServices(), $applicant->industry);
        EnumAssertions::assertSameEnum(ApplicantType::entity(), $applicant->applicantType);

        $this->assertMatchesJsonSnapshot(Arr::except($applicant->toArray(), [
            'applicantId', // This changes every time and will break the snapshot
        ]));
    }

    /** @test */
    public function it_maps_trading_address_for_a_self_employed_person()
    {
        $app = Application::factory()->commercialIndividual()->create();
        $app->primaryApplicant()->incomes()->save(
            Income::factory([
                'abn' => '89105230019',
                'nature_of_business' => 'Financial aggregation services',
            ])->currentSelfEmployed()->for($app)
                ->for(Address::factory()->business()->for($app))->create()
        );

        $applicant = PrimaryApplicant::fromApplication($app);

        $this->assertInstanceOf(Addresses::class, $applicant->addresses);
        $this->assertInstanceOf(CommercialAddress::class, $applicant->addresses->tradingAddress);

        tap($applicant->addresses->tradingAddress, function (CommercialAddress $address) {
            $this->assertTrue($address->postalAddressSameAsTrading);
            $this->assertTrue($address->registeredAddressSameAsTrading);

            $this->assertSame('262 Marion Road', $address->addressLine1);
            $this->assertSame('Netley', $address->suburb);
            $this->assertSame('5037', $address->postcode);

            $this->assertTrue($address->countryCode->is('AUS'));

            EnumAssertions::assertSameEnum(State::SA(), $address->state);
        });
    }

    /** @test */
    public function it_accepts_null_abn_and_acn_from_a_self_employed_person()
    {
        $app = Application::factory()->commercialIndividual()->create();
        $app->primaryApplicant()->incomes()->save(
            Income::factory([
                'abn' => null,
            ])->currentSelfEmployed()->for($app)->create()
        );

        $applicant = PrimaryApplicant::fromApplication($app);

        $this->assertNull($applicant->abn);
        $this->assertNull($applicant->acn);
    }
}
