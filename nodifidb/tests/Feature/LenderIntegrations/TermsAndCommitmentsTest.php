<?php

namespace Tests\Unit\Helpers;

use App\Http\Helpers\LenderHelpers;
use App\Models\Application\Application;
use App\Models\Application\Term;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class TermsAndCommitmentsTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutEvents();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /**
     * @test
     */
    public function application_can_create_multiple_commitments()
    {
        $application = FactoryHelpers::factory('applications')->create();
        $application->loan()->save(
            FactoryHelpers::factory('loans')->make()
        );

        $groupSlugs = [
            'plenti-asset-submission' => 'api-personal-plenti',
            'society-pl-submission' => 'api-personal-society-one',
            'now-pl-submission-individual' => 'api-personal-now-finance',
        ];

        foreach ($groupSlugs as $slug => $lender) {
            $application->loan()->update([
                'selected_lender_quote_algorithm_slug' => $lender,
            ]);

            $this->withResourceType('commitments')
             ->doCreate($this->payload('lender-integrations/create-commitments', [
                    'applicationId' => $application->getKey(),
                    'terms' => Term::forGroup($slug)->pluck('id'),
             ]))
             ->assertStatus(201);

            tap($application->fresh(), function (Application $application) use ($lender) {
                $this->assertSame($lender, data_get($application, 'loan.selected_lender_quote_algorithm_slug'));
            });
        }

        tap($application->fresh(), function (Application $application) {
            $this->assertEquals(3, $application->commitments->count());

            $this->assertSame('api-personal-now-finance', data_get($application, 'loan.selected_lender_quote_algorithm_slug'));
        });
    }

    /**
     * @test
     * @dataProvider termsPerLender
     */
    public function it_correctly_gets_the_terms_and_conditions(string $groupSlug, array $expectedTerms)
    {
        $application = FactoryHelpers::factory('applications')->create();

        $groupSlugs = ['plenti-asset-submission', 'society-pl-submission',
            'now-pl-submission-individual', 'now-pl-submission-joint',
        ];

        foreach ($groupSlugs as $slug) {
            $this->withResourceType('commitments')
             ->doCreate($this->payload('lender-integrations/create-commitments', [
                    'applicationId' => $application->getKey(),
                    'terms' => Term::forGroup($slug)->pluck('id'),
             ]))
             ->assertStatus(201);
        }

        $this->assertEquals(4, $application->commitments->count());
        $this->assertEqualsCanonicalizing($expectedTerms, LenderHelpers::getCommittedTermSlugs($application, $groupSlug)->toArray());
    }

    public function termsPerLender(): iterable
    {
        yield 'Plenti' => [
            'plenti-asset-submission',
            [
                'plenti-privacy-001',
                'plenti-credit-reporting-001',
                'plenti-credit-guide-001',
                'plenti-balloon-001',
            ],
        ];

        yield 'Society One' => [
            'society-pl-submission',
            [
                'society-privacy-disclosure-001',
                'society-credit-check-001',
            ],
        ];

        yield 'Now Finance Individual' => [
            'now-pl-submission-individual',
            [
                'now-access-001',
                'now-accuracy-001',
                'now-privacy-001',
                'now-discretionary-expenses-001',
                'now-electronic-communication-001',
                'now-equifax-verification-exchange-001',
            ],
        ];

        yield 'Now Finance Joint' => [
            'now-pl-submission-joint',
            [
                'now-access-002',
                'now-accuracy-002',
                'now-privacy-002',
                'now-discretionary-expenses-002',
                'now-electronic-communication-002',
                'now-equifax-verification-exchange-002',
            ],
        ];
    }
}
