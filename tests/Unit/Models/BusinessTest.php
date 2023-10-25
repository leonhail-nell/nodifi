<?php

namespace Tests\Unit\Models;

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Date;
use Illuminate\Foundation\Testing\Concerns\InteractsWithTime;
use Illuminate\Support\Collection;
use Tests\TenantedTestCase;

class BusinessTest extends TenantedTestCase
{
    use MakesJsonApiRequests;
    use InteractsWithTime;

    /** @test */
    public function it_identifies_primary_business(): void
    {
        /** @var \App\Models\Application\Business */
        $business = Business::factory()->primaryCompanyBusiness()->create();

        $this->assertTrue($business->isPrimaryBusiness());

        $this->assertTrue(
            Business::primaryBusiness()->firstWhere('id', $business->id)->is($business)
        );
    }

    /** @test */
    public function it_identifies_non_primary_business(): void
    {
        /** @var \App\Models\Application\Business */
        $business = Business::factory()->companyTrustee()->create();

        $this->assertFalse($business->isPrimaryBusiness());

        $this->assertNull(
            Business::primaryBusiness()->firstWhere('id', $business->id)
        );
    }

    /** @test */
    public function it_externally_identifies_a_business()
    {
        $business = Business::factory()
            ->for(Application::factory([
                'guid' => 'the-testing-guid',
            ]))
            ->make(['id' => 123098]);

        $this->assertSame('the-testing-guid-businesses-123098', $business->external_identifier);
    }

    /** @test */
    public function it_identifies_business_directors()
    {
        $business = Business::factory()
            ->has(Part::factory()->director()->for(Person::factory([
                'first_name' => 'Quentin',
                'last_name' => 'Tarantino',
            ]), 'child'), 'childParts')
            ->has(Part::factory()->partner()->for(Person::factory([
                'first_name' => 'Daniella',
                'last_name' => 'Pick',
            ]), 'child'), 'childParts')
            ->create();

        tap($business->load('directors.child')->directors, function (Collection $directors) {
            $this->assertCount(1, $directors);
            $this->assertSame('Quentin Tarantino', $directors->first()->child_partable->name());

            $this->assertFalse($directors->contains(function (Part $part) {
                return $part->child_partable->name() === 'Daniella Pick';
            }));
        });
    }

    /**
     * @test
     *
     * @dataProvider abnProvider
     */
    public function it_correctly_sets_abn_number(string $abn)
    {
        $this->assertSame('89105230019', Business::factory()->create(['abn_number' => $abn])->abn_number);
    }

    /**
     * @test
     *
     * @dataProvider acnProvider
     */
    public function it_correctly_sets_acn_number(string $acn)
    {
        $this->assertSame('105230019', Business::factory()->make(['acn_number' => $acn])->acn_number);
    }

    /** @test */
    public function it_handles_setting_invalid_acn_number()
    {
        $this->assertNull(Business::factory()->make([
            'acn_number' => '123456789',
        ])->acn_number);
    }

    /**
     * @test
     *
     * @dataProvider abnProvider
     */
    public function it_correctly_sets_previous_abn(string $abn)
    {
        $this->assertSame('89105230019', Business::factory()->create(['previous_abn' => $abn])->previous_abn);
    }

    /** @test */
    public function it_formats_existing_abn_records()
    {
        $business = Business::make()->setRawAttributes([
            'abn_number' => '89 105 230 019',
            'previous_abn' => ' 89 abc105 230def 019 ',
        ]);

        $this->assertSame('89105230019', $business->abn_number);
        $this->assertSame('89105230019', $business->previous_abn);
    }

    /** @test */
    public function it_formats_existing_acn_records()
    {
        $this->assertSame('105230019', Business::make()->setRawAttributes([
            'acn_number' => '105 230 019',
        ])->acn_number);
    }

    /** @test */
    public function it_determines_a_business_is_a_trust()
    {
        $this->assertTrue(Business::make([
            'kind_id' => (string) Kinds\Business::trust(),
        ])->isTrust());

        $this->assertFalse(Business::make([
            'kind_id' => (string) Kinds\Business::company(),
        ])->isTrust());
    }

    /** @test */
    public function it_determines_a_business_is_an_applicant()
    {
        $this->assertTrue(Business::make()->setRelation('parentParts', collect([
            Part::make()->forceFill([
                'kind_id' => (string) Kinds\Part::applicant(),
            ]),
        ]))->isApplicant());

        $this->assertFalse(Business::make()->setRelation('parentParts', collect([
            Part::make()->forceFill([
                'kind_id' => (string) Kinds\Part::trustee(),
            ]),
        ]))->isApplicant());
    }

    /** @test */
    public function it_determines_a_business_is_a_trustee()
    {
        $this->assertTrue(Business::make()->setRelation('parentParts', collect([
            Part::make()->forceFill([
                'kind_id' => (string) Kinds\Part::trustee(),
            ]),
        ]))->isTrustee());

        $this->assertFalse(Business::make()->setRelation('parentParts', collect([
            Part::make()->forceFill([
                'kind_id' => (string) Kinds\Part::applicant(),
            ]),
        ]))->isTrustee());
    }

    /** @test */
    public function it_determines_a_business_is_a_company()
    {
        $this->assertTrue(Business::make([
            'kind_id' => (string) Kinds\Business::company(),
        ])->isCompany());

        $this->assertFalse(Business::make([
            'kind_id' => (string) Kinds\Business::trust(),
        ])->isCompany());
    }

    /** @test */
    public function it_determines_a_business_is_a_company_applicant()
    {
        $this->assertTrue(Business::make()->forceFill([
            'kind_id' => (string) Kinds\Business::company(),
        ])->setRelation('parentParts', collect([
            Part::make()->forceFill([
                'kind_id' => (string) Kinds\Part::applicant(),
            ]),
        ]))->isCompanyApplicant());

        $this->assertFalse(Business::make()->forceFill([
            'kind_id' => (string) Kinds\Business::trust(),
        ])->setRelation('parentParts', collect([
            Part::make()->forceFill([
                'kind_id' => (string) Kinds\Part::applicant(),
            ]),
        ]))->isCompanyApplicant());
    }

    /** @test */
    public function it_determines_a_business_is_a_trust_applicant()
    {
        $this->assertTrue(Business::make()->forceFill([
            'kind_id' => (string) Kinds\Business::trust(),
        ])->setRelation('parentParts', collect([
            Part::make()->forceFill([
                'kind_id' => (string) Kinds\Part::applicant(),
            ]),
        ]))->isTrustApplicant());

        $this->assertFalse(Business::make()->forceFill([
            'kind_id' => (string) Kinds\Business::company(),
        ])->setRelation('parentParts', collect([
            Part::make()->forceFill([
                'kind_id' => (string) Kinds\Part::applicant(),
            ]),
        ]))->isTrustApplicant());
    }

    /** @test */
    public function it_resolves_current_address(): void
    {
        $this->freezeTime();

        $business = Business::factory()
            ->withAddress()
            ->withAddress()
            ->withAddress()
            ->create();

        $this->travelTo(Date::now()->addDay());

        $business->addresses()->save(
            $address = Address::factory()->make()
        );

        $this->travelTo(Date::now()->subDays(2));

        $business->addresses()->save(
            Address::factory()->make()
        );

        $this->assertInstanceOf(Address::class, $business->current_address);
        $this->assertEquals($address->id, $business->current_address->id);
    }

    /** @test */
    public function it_resolves_current_address_with_no_addresses(): void
    {
        $this->assertNull(Business::factory()->create()->current_address);
    }

    public function abnProvider(): iterable
    {
        yield 'No spaces' => ['89105230019'];
        yield 'With spaces in between' => ['89 105 230 019'];
        yield 'With front spaces' => [' 89 105230019'];
        yield 'With back spaces' => ['89 105230 019 '];
        yield 'With non-numeric values' => [' ab89 cde 105 fg230 019hi j'];
    }

    public function acnProvider(): iterable
    {
        yield 'No spaces' => ['105230019'];
        yield 'With spaces in between' => ['105 230 019'];
        yield 'With front spaces' => [' 105230019'];
        yield 'With back spaces' => [' 105230 019 '];
        yield 'With non-numeric values' => [' cde 105 fg230 019hi j'];
    }
}
