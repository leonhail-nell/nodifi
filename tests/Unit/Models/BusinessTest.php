<?php

namespace Tests\Unit\Models;

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Models\Application\Person;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class BusinessTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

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
    public function it_accepts_abn_null_values(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $application = Application::factory()->create();

        $this
            ->withResourceType('businesses')
            ->doCreate([
                'type' => 'businesses',
                'attributes' => [
                    'abn-number' => null,
                ],
                'relationships' => [
                    'application' => [
                        'data' => [
                            'type' => 'applications',
                            'id' => (string) $application->getKey(),
                        ],
                    ],
                ],
            ])->assertStatus(Response::HTTP_CREATED);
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
}
