<?php

namespace Tests\Unit\Lenders\Pepper\Mapping\Commercial;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Address as CommercialAddress;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Addresses;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\PrimaryApplicant;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\PrimaryApplicant\AbnContinuity;
use App\Lenders\Integrations\Pepper\DataTransferObjects\PaymentDetails;
use App\Lenders\Integrations\Pepper\Enum\Commercial\ApplicantType;
use App\Lenders\Integrations\Pepper\Enum\IndustryType;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Loan;
use Illuminate\Support\Arr;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Pepper
 * @group Lenders-PepperCommercial
 */
class PrimaryApplicantTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_maps_a_primary_applicant()
    {
        $applicant = PrimaryApplicant::fromBusiness(
            Business::factory()
                ->lmgaf()
                ->for(Application::factory()->has(Loan::factory()->commercialEntity()))
                ->create()
        );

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
    public function it_maps_registered_business_address()
    {
        $applicant = PrimaryApplicant::fromBusiness(
            Business::factory()
                ->lmgaf()
                ->for(Application::factory()->has(Loan::factory()->commercialEntity()))
                ->has(Address::factory()->business())
                ->create()
        );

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
    public function it_maps_payment_details()
    {
        $applicant = PrimaryApplicant::fromBusiness(
            Business::factory()
                ->for(Application::factory()->has(Loan::factory()->commercialEntity()))
                ->lmgaf()
                ->has(Address::factory()->business())
                ->create()
        );

        $this->assertInstanceOf(PaymentDetails::class, $applicant->paymentDetails);

        tap($applicant->paymentDetails, function (PaymentDetails $details) {
            $this->assertSame('Commercial Bank', $details->accountName);
            $this->assertSame('9012345', $details->accountNumber);
            $this->assertTrue($details->bsb->is('234567'));
        });
    }

    /** @test */
    public function it_accepts_null_abn_and_acn()
    {
        $applicant = PrimaryApplicant::fromBusiness(
            Business::factory()
                ->for(Application::factory()->has(Loan::factory()->commercialEntity()))
                ->make([
                    'abn_number' => null,
                    'acn_number' => null,
                ])
        );

        $this->assertNull($applicant->abn);
        $this->assertNull($applicant->acn);
    }
}
