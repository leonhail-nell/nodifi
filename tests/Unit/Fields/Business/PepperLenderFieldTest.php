<?php

namespace Tests\Unit\Fields\Business;

use App\DataTransferObjects\Lender\Business as LenderBusiness;
use App\Lenders\Integrations\Pepper\Enum\Commercial\Title;
use App\Lenders\Integrations\Pepper\Enum\Commercial\YesNo;
use App\Lenders\Integrations\Pepper\Enum\IndustryType;
use App\Models\Application\Business;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

class PepperLenderFieldTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_handles_null_lender_field()
    {
        $business = Business::factory()->create([
            'nature_of_business' => null,
            'lender' => null,
        ]);

        $this->assertNull($business->lender->pepper->industry);
        $this->assertNull($business->lender->pepper->mainBusinessActivity);
        $this->assertNull($business->lender->pepper->previousIndustry);
        $this->assertNull($business->lender->pepper->title);
        $this->assertNull($business->lender->pepper->firstName);
        $this->assertNull($business->lender->pepper->lastName);
        $this->assertNull($business->lender->pepper->mobile);
        $this->assertNull($business->lender->pepper->email);
        $this->assertNull($business->lender->pepper->isAuthorisedSignatory);
    }

    /** @test */
    public function it_can_access_lender_field_data()
    {
        $business = Business::factory()->make([
            'nature_of_business' => 'testing things',
            'lender' => [
                'pepper' => [
                    'industry' => IndustryType::financialAndInsuranceServices(),
                    'previousIndustry' => IndustryType::accommodationAndFoodServices(),
                    'title' => Title::director,
                    'firstName' => 'The First Name',
                    'lastName' => 'The Last Name',
                    'mobile' => '0498765432',
                    'email' => 'the.email@test.com',
                    'isAuthorisedSignatory' => YesNo::yes,
                ],
            ],
        ]);

        $this->assertSame('testing things', $business->lender->pepper->mainBusinessActivity);
        $this->assertSame('The First Name', $business->lender->pepper->firstName);
        $this->assertSame('The Last Name', $business->lender->pepper->lastName);
        $this->assertSame('0498765432', $business->lender->pepper->mobile);
        $this->assertSame('the.email@test.com', $business->lender->pepper->email);
        $this->assertSame(YesNo::yes->value, $business->lender->pepper->isAuthorisedSignatory->value);
        $this->assertSame(Title::director->value, $business->lender->pepper->title->value);

        EnumAssertions::assertSameEnum(IndustryType::financialAndInsuranceServices(), $business->lender->pepper->industry);
        EnumAssertions::assertSameEnum(IndustryType::accommodationAndFoodServices(), $business->lender->pepper->previousIndustry);

        $this->assertMatchesJsonSnapshot($business->lender->pepper->toArray());
    }

    /** @test */
    public function it_can_update_lender_field_data()
    {

        $business = Business::factory()->create([
            'nature_of_business' => 'testing things',
            'lender' => [
                'pepper' => [
                    'industry' => IndustryType::financialAndInsuranceServices(),
                    'previousIndustry' => IndustryType::accommodationAndFoodServices(),
                    'title' => Title::director,
                    'firstName' => 'The First Name',
                    'lastName' => 'The Last Name',
                    'mobile' => '0498765432',
                    'email' => 'the.email@test.com',
                    'isAuthorisedSignatory' => YesNo::yes,
                ],
            ],
        ]);

        $business->nature_of_business = 'testing different things';
        $business->lender->pepper->industry = IndustryType::mining();
        $business->lender->pepper->previousIndustry = IndustryType::manufacturing();
        $business->lender->pepper->title = Title::secretary;
        $business->lender->pepper->firstName = 'First Name';
        $business->lender->pepper->lastName = 'Last Name';
        $business->lender->pepper->mobile = '0498765400';
        $business->lender->pepper->email = 'the.email.again@test.com';
        $business->lender->pepper->isAuthorisedSignatory = YesNo::no;

        EnumAssertions::assertSameEnum(IndustryType::mining(), $business->lender->pepper->industry);
        EnumAssertions::assertSameEnum(IndustryType::manufacturing(), $business->lender->pepper->previousIndustry);

        $this->assertSame('testing different things', $business->lender->pepper->mainBusinessActivity);
        $this->assertSame('First Name', $business->lender->pepper->firstName);
        $this->assertSame('Last Name', $business->lender->pepper->lastName);
        $this->assertSame('0498765400', $business->lender->pepper->mobile);
        $this->assertSame('the.email.again@test.com', $business->lender->pepper->email);
        $this->assertSame(YesNo::no->value, $business->lender->pepper->isAuthorisedSignatory->value);
        $this->assertSame(Title::secretary->value, $business->lender->pepper->title->value);

        $business->save();

        EnumAssertions::assertSameEnum(IndustryType::mining(), $business->lender->pepper->industry);
        EnumAssertions::assertSameEnum(IndustryType::manufacturing(), $business->lender->pepper->previousIndustry);

        $this->assertSame('testing different things', $business->fresh()->lender->pepper->mainBusinessActivity);
    }

    /** @test */
    public function it_can_set_a_lender_field_null()
    {
        $business = Business::factory()->create([
            'nature_of_business' => 'testing things',
            'lender' => [
                'pepper' => [
                    'industry' => IndustryType::financialAndInsuranceServices(),
                    'previousIndustry' => IndustryType::accommodationAndFoodServices(),
                    'title' => Title::director,
                    'firstName' => 'The First Name',
                    'lastName' => 'The Last Name',
                    'mobile' => '0498765432',
                    'email' => 'the.email@test.com',
                    'isAuthorisedSignatory' => YesNo::yes,
                ],
            ],
        ]);

        $this->assertInstanceOf(LenderBusiness::class, $business->lender);

        EnumAssertions::assertSameEnum(IndustryType::financialAndInsuranceServices(), $business->lender->pepper->industry);
        EnumAssertions::assertSameEnum(IndustryType::accommodationAndFoodServices(), $business->lender->pepper->previousIndustry);

        $this->assertSame('The First Name', $business->lender->pepper->firstName);
        $this->assertSame('The Last Name', $business->lender->pepper->lastName);
        $this->assertSame('0498765432', $business->lender->pepper->mobile);
        $this->assertSame('the.email@test.com', $business->lender->pepper->email);
        $this->assertSame(YesNo::yes->value, $business->lender->pepper->isAuthorisedSignatory->value);
        $this->assertSame(Title::director->value, $business->lender->pepper->title->value);

        $business->lender->pepper->industry = null;
        $business->lender->pepper->previousIndustry = null;
        $business->lender->pepper->previousIndustry = null;
        $business->lender->pepper->title = null;
        $business->lender->pepper->firstName = null;
        $business->lender->pepper->lastName = null;
        $business->lender->pepper->mobile = null;
        $business->lender->pepper->email = null;
        $business->lender->pepper->isAuthorisedSignatory = null;

        $this->assertNull($business->lender->pepper->industry);
        $this->assertNull($business->lender->pepper->previousIndustry);
        $this->assertNull($business->lender->pepper->title);
        $this->assertNull($business->lender->pepper->firstName);
        $this->assertNull($business->lender->pepper->lastName);
        $this->assertNull($business->lender->pepper->mobile);
        $this->assertNull($business->lender->pepper->email);
        $this->assertNull($business->lender->pepper->isAuthorisedSignatory);

        $business->save();

        $this->assertNull($business->lender->pepper->industry);
        $this->assertNull($business->lender->pepper->previousIndustry);
        $this->assertNull($business->lender->pepper->title);
        $this->assertNull($business->lender->pepper->firstName);
        $this->assertNull($business->lender->pepper->lastName);
        $this->assertNull($business->lender->pepper->mobile);
        $this->assertNull($business->lender->pepper->email);
        $this->assertNull($business->lender->pepper->isAuthorisedSignatory);
    }

    /** @test */
    public function it_can_persist_a_lender_field_as_null()
    {
        $business = Business::factory()->create([
            'nature_of_business' => 'testing things',
            'lender' => [
                'pepper' => [
                    'industry' => IndustryType::financialAndInsuranceServices(),
                    'previousIndustry' => IndustryType::accommodationAndFoodServices(),
                    'title' => Title::director,
                    'firstName' => 'The First Name',
                    'lastName' => 'The Last Name',
                    'mobile' => '0498765432',
                    'email' => 'the.email@test.com',
                    'isAuthorisedSignatory' => YesNo::yes,
                ],
            ],
        ]);

        $this->assertInstanceOf(LenderBusiness::class, $business->lender);

        $business->update([
            'nature_of_business' => null,
            'lender' => null,
        ]);

        $this->assertInstanceOf(LenderBusiness::class, $business->lender);
        $this->assertNull($business->lender->pepper->industry);
        $this->assertNull($business->lender->pepper->mainBusinessActivity);
        $this->assertNull($business->lender->pepper->previousIndustry);
        $this->assertNull($business->lender->pepper->title);
        $this->assertNull($business->lender->pepper->firstName);
        $this->assertNull($business->lender->pepper->lastName);
        $this->assertNull($business->lender->pepper->mobile);
        $this->assertNull($business->lender->pepper->email);
        $this->assertNull($business->lender->pepper->isAuthorisedSignatory);
    }
}
