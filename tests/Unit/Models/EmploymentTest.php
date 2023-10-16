<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Data\Address;
use App\Data\Employer;
use App\Data\Person;
use App\Models\Application as Models;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use App\Values\Abn;
use Illuminate\Support\Facades\Date;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

class EmploymentTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_payg_employment()
    {
        Models\Employment::factory()->paygEmployment()->current()->create();

        tap(Models\Employment::first(), function (Models\Employment $employment) {
            EnumAssertions::assertSameEnumValue(Kinds\Income::PAYGEmployment(), $employment->kind_id);
            EnumAssertions::assertSameEnumValue(Values\IncomeSituation::current(), $employment->income_situation);
        });
    }

    /** @test */
    public function it_can_identify_payg_employer_details()
    {
        /** @var \App\Models\Application\Employment */
        $employment = Models\Employment::factory()
            ->for(Models\Address::factory([
                'street_number' => 'Level 1A, 262',
                'street_name' => 'Marion',
                'street_type' => 'Road',
                'suburb' => 'Netley',
                'state' => 'South Australia',
                'country' => 'Australia',
                'postcode' => '5037',
            ]))
            ->paygEmployment()
            ->create([
                'abn' => '56756881314',
                'employer_name' => 'Loan Market Group',
                'employment_contact_person' => 'Sam Greenwood',
                'contact_person_direct_mobile' => '0400 000 000',
                'employment_contact_phone' => '08 81234 567',
            ]);

        $this->assertInstanceOf(Employer::class, $employment->employer);
        $this->assertSame('Loan Market Group', $employment->employer->name);

        $this->assertInstanceOf(Abn::class, $employment->employer->abn);
        $this->assertSame('56756881314', $employment->employer->abn->value);

        $this->assertInstanceOf(Person::class, $employment->employer->contact);
        $this->assertSame('Sam Greenwood', $employment->employer->contact->name);
        $this->assertSame('0400000000', $employment->employer->contact->mobile);
        $this->assertSame('0881234567', $employment->employer->contact->phone);

        $this->assertInstanceOf(Address::class, $employment->employer->address);
        $this->assertSame('Level 1A, 262 Marion Road', $employment->employer->address->line1);
        $this->assertSame('Netley', $employment->employer->address->suburb);
        $this->assertSame('South Australia', $employment->employer->address->state);
        $this->assertSame('Australia', $employment->employer->address->country);
        $this->assertSame('5037', $employment->employer->address->postcode);
    }

    /** @test */
    public function it_handles_missing_employer_details()
    {
        // It is common that previous employment contact data is missing as we had
        // previously not captured this information, so account for it vs error.
        /** @var \App\Models\Application\Employment */
        $employment = Models\Employment::factory()->previous()->paygEmployment()->create();

        $this->assertNull($employment->employer->abn);
        $this->assertSame('N/A', $employment->employer->name);
        $this->assertSame('N/A', $employment->employer->contact->name);
        $this->assertSame('N/A', $employment->employer->contact->mobile);
        $this->assertSame('N/A', $employment->employer->contact->phone);
        $this->assertNull($employment->employer->address);
    }

    /** @test */
    public function it_identifies_self_employed_income()
    {
        Models\Employment::factory()->selfEmployed()->current()->create();

        tap(Models\Employment::first(), function (Models\Employment $employment) {
            EnumAssertions::assertSameEnumValue(Kinds\Income::selfEmployed(), $employment->kind_id);
            EnumAssertions::assertSameEnumValue(Values\IncomeSituation::current(), $employment->income_situation);
        });
    }

    /** @test */
    public function it_can_identify_self_employment_details()
    {
        /** @var \App\Models\Application\Employment */
        $employment = Models\Employment::factory()
            ->for(Models\Address::factory([
                'street_number' => 'Level 1A, 262',
                'street_name' => 'Marion',
                'street_type' => 'Road',
                'suburb' => 'Netley',
                'state' => 'South Australia',
                'country' => 'Australia',
                'postcode' => '5037',
            ]))
            ->selfEmployed()
            ->create([
                'abn' => '42423778788',
                'business_name' => 'Self-Employed Person',
            ]);

        $employment->people()->attach(Models\Person::factory()->create([
            'first_name' => 'Matt',
            'middle_name' => 'Gerhard',
            'last_name' => 'Rogahn',
            'mobile_phone' => '0447050419',
            'other_phone' => '0267504012',
        ]));

        $this->assertInstanceOf(Employer::class, $employment->employer);
        $this->assertSame('Self-Employed Person', $employment->employer->name);

        $this->assertInstanceOf(Abn::class, $employment->employer->abn);
        $this->assertSame('42423778788', $employment->employer->abn->value);

        $this->assertInstanceOf(Person::class, $employment->employer->contact);
        $this->assertSame('Matt Gerhard Rogahn', $employment->employer->contact->name);
        $this->assertSame('0447050419', $employment->employer->contact->mobile);
        $this->assertSame('0267504012', $employment->employer->contact->phone);

        $this->assertInstanceOf(Address::class, $employment->employer->address);
        $this->assertSame('Level 1A, 262 Marion Road', $employment->employer->address->line1);
        $this->assertSame('Netley', $employment->employer->address->suburb);
        $this->assertSame('South Australia', $employment->employer->address->state);
        $this->assertSame('Australia', $employment->employer->address->country);
        $this->assertSame('5037', $employment->employer->address->postcode);
    }

    /** @test */
    public function it_handles_missing_self_employment_Details()
    {
        // It is common that previous employment contact data is missing as we had
        // previously not captured this information, so account for it vs error.
        /** @var \App\Models\Application\Employment */
        $employment = Models\Employment::factory()->previous()->selfEmployed()->create();

        $this->assertNull($employment->employer->abn);
        $this->assertSame('N/A', $employment->employer->name);
        $this->assertSame('N/A', $employment->employer->contact->name);
        $this->assertSame('N/A', $employment->employer->contact->mobile);
        $this->assertSame('N/A', $employment->employer->contact->phone);
        $this->assertNull($employment->employer->address);
    }

    /** @test */
    public function it_identifies_oldest_current_employment_as_primray()
    {
        $resolved = Models\Employment::factory()->current()->paygEmployment()->create([
            'start_date' => Date::today()->subYears(5),
        ]);

        Models\Employment::factory()->current()->selfEmployed()->create([
            'start_date' => Date::today()->subYears(2),
        ]);

        $this->assertSame(2, Models\Employment::count());

        $this->assertTrue(Models\Employment::primary()->first()->is($resolved));
        $this->assertCount(1, Models\Employment::primary()->get());
    }

    /** @test */
    public function it_identifies_previous_income_as_employment()
    {
        Models\Employment::factory()->paygEmployment()->previous()->create();

        $this->assertTrue(Models\Employment::exists());
    }

    /**
     * @test
     *
     * @dataProvider incomeProvider
     *
     * @param  (callable(): \App\Nodifi\Enum\Kinds\Income)  $kind
     */
    public function it_does_not_identify_other_employment_types(callable $kind)
    {
        Models\Income::factory()->current()->create([
            'kind_id' => $kind()->value,
        ]);

        $this->assertTrue(Models\Employment::doesntExist());
    }

    public function incomeProvider(): iterable
    {
        yield 'Age Pension' => [fn () => Kinds\Income::agePension()];
        yield 'Carer Allowance' => [fn () => Kinds\Income::carerAllowance()];
        yield 'Child Care Benefit' => [fn () => Kinds\Income::childCareBenefit()];
        yield 'Defence Service Pension' => [fn () => Kinds\Income::defenceServicePension()];
        yield 'Disability Support Pension' => [fn () => Kinds\Income::disabilitySupportPension()];
        yield 'Family Allowance' => [fn () => Kinds\Income::familyAllowance()];
        yield 'Family Tax Benefit' => [fn () => Kinds\Income::familyTaxBenefit()];
        yield 'Newstart' => [fn () => Kinds\Income::newstart()];
        yield 'Other Benefits' => [fn () => Kinds\Income::otherBenefits()];
        yield 'Parenting Payments' => [fn () => Kinds\Income::parentingPayments()];
        yield 'Widows Allowance' => [fn () => Kinds\Income::widowsAllowance()];
        yield 'Youth Allowance' => [fn () => Kinds\Income::youthAllowance()];
        yield 'Child Support' => [fn () => Kinds\Income::childSupport()];
        yield 'Company Director' => [fn () => Kinds\Income::companyDirector()];
        yield 'Dividends' => [fn () => Kinds\Income::dividends()];
        yield 'Other Investment' => [fn () => Kinds\Income::otherInvestment()];
        yield 'Private Pension' => [fn () => Kinds\Income::privatePension()];
        yield 'Rental Income' => [fn () => Kinds\Income::rentalIncome()];
        yield 'Superannuation' => [fn () => Kinds\Income::superannuation()];
        yield 'No Income' => [fn () => Kinds\Income::noIncome()];
        yield 'Income Protection Payment' => [fn () => Kinds\Income::incomeProtectionPayment()];
        yield 'Other Income' => [fn () => Kinds\Income::otherIncome()];
        yield 'Workers Compensation' => [fn () => Kinds\Income::workersCompensation()];
        yield 'Business Income' => [fn () => Kinds\Income::businessIncome()];
    }
}
