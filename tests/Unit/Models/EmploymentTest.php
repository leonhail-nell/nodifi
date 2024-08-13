<?php

declare(strict_types=1);

use App\Data\Address;
use App\Data\Employer;
use App\Data\PersonData;
use App\Models\Application as Models;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use App\Values\Abn;
use Illuminate\Support\Facades\Date;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('identifies payg employment', function () {
    Models\Employment::factory()->paygEmployment()->current()->create();

    tap(Models\Employment::first(), function (Models\Employment $employment) {
        EnumAssertions::assertSameEnumValue(Kinds\Income::PAYGEmployment(), $employment->kind_id);
        EnumAssertions::assertSameEnumValue(Values\IncomeSituation::current(), $employment->income_situation);
    });
});

it('can identify payg employer details', function () {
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
        ->withPerson()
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

    $this->assertInstanceOf(PersonData::class, $employment->employer->contact);
    $this->assertSame('Sam Greenwood', $employment->employer->contact->name);
    $this->assertSame('0400000000', $employment->employer->contact->mobile);
    $this->assertSame('0881234567', $employment->employer->contact->phone);

    $this->assertInstanceOf(Address::class, $employment->employer->address);
    $this->assertSame('Level 1A, 262 Marion Road', $employment->employer->address->line1);
    $this->assertSame('Netley', $employment->employer->address->suburb);
    $this->assertSame('South Australia', $employment->employer->address->state);
    $this->assertSame('Australia', $employment->employer->address->country);
    $this->assertSame('5037', $employment->employer->address->postcode);
});

it('handles missing employer details', function () {
    // It is common that previous employment contact data is missing as we had
    // previously not captured this information, so account for it vs error.
    /** @var \App\Models\Application\Employment */
    $employment = Models\Employment::factory()
        ->previous()
        ->paygEmployment()
        ->withPerson()
        ->create();

    $this->assertNull($employment->employer->abn);
    $this->assertSame('N/A', $employment->employer->name);
    $this->assertSame('N/A', $employment->employer->contact->name);
    $this->assertSame('N/A', $employment->employer->contact->mobile);
    $this->assertSame('N/A', $employment->employer->contact->phone);
    $this->assertNull($employment->employer->address);
});

it('identifies self employed income', function () {
    Models\Employment::factory()->selfEmployed()->current()->create();

    tap(Models\Employment::first(), function (Models\Employment $employment) {
        EnumAssertions::assertSameEnumValue(Kinds\Income::selfEmployed(), $employment->kind_id);
        EnumAssertions::assertSameEnumValue(Values\IncomeSituation::current(), $employment->income_situation);
    });
});

it('can identify self employment details', function () {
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

    $this->assertInstanceOf(PersonData::class, $employment->employer->contact);
    $this->assertSame('Matt Gerhard Rogahn', $employment->employer->contact->name);
    $this->assertSame('0447050419', $employment->employer->contact->mobile);
    $this->assertSame('0267504012', $employment->employer->contact->phone);

    $this->assertInstanceOf(Address::class, $employment->employer->address);
    $this->assertSame('Level 1A, 262 Marion Road', $employment->employer->address->line1);
    $this->assertSame('Netley', $employment->employer->address->suburb);
    $this->assertSame('South Australia', $employment->employer->address->state);
    $this->assertSame('Australia', $employment->employer->address->country);
    $this->assertSame('5037', $employment->employer->address->postcode);
});

it('handles missing self employment Details', function () {
    // It is common that previous employment contact data is missing as we had
    // previously not captured this information, so account for it vs error.
    /** @var \App\Models\Application\Employment */
    $employment = Models\Employment::factory()
        ->previous()
        ->selfEmployed()
        ->withPerson()
        ->create();

    $this->assertNull($employment->employer->abn);
    $this->assertSame('N/A', $employment->employer->name);
    $this->assertSame('N/A', $employment->employer->contact->name);
    $this->assertSame('N/A', $employment->employer->contact->mobile);
    $this->assertSame('N/A', $employment->employer->contact->phone);
    $this->assertNull($employment->employer->address);
});

it('identifies oldest current employment as primray', function () {
    $resolved = Models\Employment::factory()->current()->paygEmployment()->create([
        'start_date' => Date::today()->subYears(5),
    ]);

    Models\Employment::factory()->current()->selfEmployed()->create([
        'start_date' => Date::today()->subYears(2),
    ]);

    $this->assertSame(2, Models\Employment::count());

    $this->assertTrue(Models\Employment::primary()->first()->is($resolved));
    $this->assertCount(1, Models\Employment::primary()->get());
});

it('identifies previous income as employment', function () {
    Models\Employment::factory()->paygEmployment()->previous()->create();

    $this->assertTrue(Models\Employment::exists());
});

/**
 * @param  (callable(): \App\Nodifi\Enum\Kinds\Income)  $kind
 */
it('does not identify other employment types', function (callable $kind) {
    Models\Income::factory()->current()->create([
        'kind_id' => $kind()->value,
    ]);

    $this->assertTrue(Models\Employment::doesntExist());
})->with('incomeProvider');

dataset('incomeProvider', function () {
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
});
