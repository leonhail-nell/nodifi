<?php

namespace Tests\Feature\Api\Resources\Fam;

use App\DataTransferObjects\Lender\Business as LenderBusiness;
use App\Lenders\Integrations\Pepper\Enum\IndustryType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Http\Response;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

class BusinessTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_can_create_a_business_with_lender_field_null()
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        $response = $this
            ->withResourceType('businesses')
            ->doCreate([
                'type' => 'businesses',
                'attributes' => [
                    'lender' => null,
                ],
                'relationships' => [
                    'application' => [
                        'data' => [
                            'type' => 'applications',
                            'id' => (string) $application->getKey(),
                        ],
                    ],
                ],
            ])
            ->tap(function (TestResponse $r) {
                $this->assertNull($r->json('data.attributes.lender.pepper.mainBusinessActivity'));
                $this->assertNull($r->json('data.attributes.lender.pepper.industry'));
            })
            ->assertStatus(Response::HTTP_CREATED);

        tap(Business::where('id', $response->json('data.id'))->value('lender'), function (LenderBusiness $lender) {
            $this->assertInstanceOf(LenderBusiness::class, $lender);

            $this->assertNull($lender->pepper->industry);
            $this->assertNull($lender->pepper->mainBusinessActivity);
        });
    }

    /** @test */
    public function it_can_display_lender_fields()
    {
        $business = Business::factory()
            ->for(Application::factory())
            ->create([
                'nature_of_business' => 'testing things',
                'lender' => [
                    'pepper' => [
                        'industry' => IndustryType::financialAndInsuranceServices(),
                    ],
                ],
            ]);

        $this
            ->withResourceType('businesses')
            ->doRead($business->id)
            ->tap(function (TestResponse $r) {
                $this->assertSame('testing things', $r->json('data.attributes.lender.pepper.mainBusinessActivity'));
                $this->assertSame(IndustryType::financialAndInsuranceServices()->value, $r->json('data.attributes.lender.pepper.industry'));
            })
            ->assertStatus(Response::HTTP_OK);
    }

    /** @test */
    public function it_can_set_lender_fields()
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        $response = $this
            ->withResourceType('businesses')
            ->doCreate([
                'type' => 'businesses',
                'attributes' => [
                    'nature_of_business' => 'testing things',
                    'lender' => [
                        'pepper' => [
                            'industry' => (string) IndustryType::financialAndInsuranceServices(),
                        ],
                    ],
                ],
                'relationships' => [
                    'application' => [
                        'data' => [
                            'type' => 'applications',
                            'id' => (string) $application->getKey(),
                        ],
                    ],
                ],
            ])
            ->tap(function (TestResponse $r) {
                $this->assertSame('testing things', $r->json('data.attributes.lender.pepper.mainBusinessActivity'));
                $this->assertSame(IndustryType::financialAndInsuranceServices()->value, $r->json('data.attributes.lender.pepper.industry'));
            })
            ->assertStatus(Response::HTTP_CREATED);

        tap(Business::firstWhere('id', $response->json('data.id')), function (Business $business) {
            $this->assertInstanceOf(LenderBusiness::class, $business->lender);

            $this->assertSame('testing things', $business->lender->pepper->mainBusinessActivity);
            EnumAssertions::assertSameEnum(IndustryType::financialAndInsuranceServices(), $business->lender->pepper->industry);
        });
    }

    /** @test */
    public function it_can_update_lender_field_data()
    {
        $business = Business::factory()
            ->for(Application::factory())
            ->create([
                'nature_of_business' => 'testing things',
                'lender' => [
                    'pepper' => [
                        'industry' => IndustryType::financialAndInsuranceServices(),
                    ],
                ],
            ]);

        $this
            ->withResourceType('businesses')
            ->doUpdate([
                'type' => 'businesses',
                'id' => (string) $business->getKey(),
                'attributes' => [
                    'nature_of_business' => 'businessy things',
                    'lender' => [
                        'pepper' => [
                            'industry' => (string) IndustryType::mining(),
                        ],
                    ],
                ],
            ])
            ->tap(function (TestResponse $r) {
                $this->assertSame('businessy things', $r->json('data.attributes.lender.pepper.mainBusinessActivity'));
                $this->assertSame(IndustryType::mining()->value, $r->json('data.attributes.lender.pepper.industry'));
            })
            ->assertStatus(Response::HTTP_OK);

        tap($business->fresh(), function (Business $business) {
            $this->assertSame('businessy things', $business->lender->pepper->mainBusinessActivity);

            EnumAssertions::assertSameEnum(IndustryType::mining(), $business->lender->pepper->industry);
        });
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
}
