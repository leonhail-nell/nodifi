<?php

namespace Tests\Feature\LenderIntegrations;

use App\Http\Helpers\LenderHelpers;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Term;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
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

    public static function termsPerLenderProvider(): iterable
    {
        yield 'Plenti' => [
            'plenti-asset-submission',
            [
                'plenti-privacy-001',
                'plenti-credit-reporting-001',
                'plenti-credit-guide-001',
                'plenti-balloon-001',
            ],
            [
                'privacyAgreement' => 'plenti-privacy-001',
                'creditReportingAgreement' => 'plenti-credit-reporting-001',
                'creditGuideConfirmation' => 'plenti-credit-guide-001',
                'balloonPaymentConsentConfirmation' => 'plenti-balloon-001',
            ],
            [
                'privacyAgreement' => true,
                'creditReportingAgreement' => true,
                'creditGuideConfirmation' => true,
                'balloonPaymentConsentConfirmation' => true,
            ],
        ];

        yield 'Society One' => [
            'society-pl-submission',
            [
                'society-privacy-disclosure-001',
                'society-credit-check-001',
            ],
            [
                'privacyDisclosureStatement' => 'society-privacy-disclosure-001',
                'electronicCommunicationConsent' => 'society-privacy-disclosure-001',
                'creditCheckConsent' => 'society-credit-check-001',
            ],
            [
                'privacyDisclosureStatement' => true,
                'electronicCommunicationConsent' => true,
                'creditCheckConsent' => true,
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
            [
                'access_seeker_authorisation' => 'now-access-001',
                'accuracy_acknowledgement' => 'now-accuracy-001',
                'privacy_consent_provided' => 'now-privacy-001',
                'discretionary_expenses_acknowledgement' => 'now-discretionary-expenses-001',
                'electronic_communication_acknowledgement' => 'now-electronic-communication-001',
                'equifax_ve_acknowledgement' => 'now-equifax-verification-exchange-001',
            ],
            [
                'access_seeker_authorisation' => true,
                'accuracy_acknowledgement' => true,
                'privacy_consent_provided' => true,
                'discretionary_expenses_acknowledgement' => true,
                'electronic_communication_acknowledgement' => true,
                'equifax_ve_acknowledgement' => true,
            ],
        ];

        yield 'Now Finance Joint' => [
            'now-pl-submission-joint',
            [
                'now-access-002',
                'now-accuracy-002',
                'now-discretionary-expenses-002',
                'now-electronic-communication-002',
                'now-equifax-verification-exchange-002',
                'now-privacy-002',
            ],
            [
                'access_seeker_authorisation' => 'now-access-002',
                'accuracy_acknowledgement' => 'now-accuracy-002',
                'privacy_consent_provided' => 'now-privacy-002',
                'discretionary_expenses_acknowledgement' => 'now-discretionary-expenses-002',
                'electronic_communication_acknowledgement' => 'now-electronic-communication-002',
                'equifax_ve_acknowledgement' => 'now-equifax-verification-exchange-002',
            ],
            [
                'access_seeker_authorisation' => true,
                'accuracy_acknowledgement' => true,
                'privacy_consent_provided' => true,
                'discretionary_expenses_acknowledgement' => true,
                'electronic_communication_acknowledgement' => true,
                'equifax_ve_acknowledgement' => true,
            ],
        ];

        yield 'Pepper' => [
            'pepper-asset-submission',
            [
                'pepper-privacy-001',
                'pepper-broker-declaration-001',
            ],
            [
                'privacyFlag' => 'pepper-privacy-001',
                'brokerDeclaration' => 'pepper-broker-declaration-001',
            ],
            [
                'privacyFlag' => true,
                'brokerDeclaration' => true,
            ],
        ];
    }

    #[Test]
    public function application_can_have_multiple_lender_commitments(): void
    {
        $application = Application::factory()->create();
        $application->loan()->save(
            Loan::factory()->make()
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

    #[DataProvider('termsPerLenderProvider')]
    #[Test]
    public function it_correctly_gets_the_terms_and_conditions(
        string $groupSlug,
        array $expectedCommitedTerms,
        array $termSlugs,
        array $expectedResult,
    ): void {
        $application = Application::factory()->create();

        $terms = Term::forGroup($groupSlug)->pluck('id');

        $this->withResourceType('commitments')
            ->doCreate($this->payload('lender-integrations/create-commitments', [
                'applicationId' => $application->getKey(),
                'terms' => $terms,
            ]))
            ->assertStatus(201);

        $actualCommittedTerms = $application->getCommittedTermsFromGroupSlug($groupSlug);

        $this->assertEquals(1, $application->commitments->count());
        $this->assertEqualsCanonicalizing($expectedCommitedTerms, $actualCommittedTerms->toArray());
        $this->assertEqualsCanonicalizing($expectedResult, LenderHelpers::getCommitmentTerms($actualCommittedTerms, $termSlugs));
    }

    #[Test]
    public function it_correctly_gets_the_terms_and_conditions_even_with_multiple_commitments(): void
    {
        $application = Application::factory()->create();

        $terms = Term::forGroup('pepper-asset-submission');

        foreach ($terms->pluck('id') as $term) {
            $this
                ->withResourceType('commitments')
                ->doCreate([
                    'type' => 'commitments',
                    'relationships' => [
                        'application' => [
                            'data' => [
                                'type' => 'applications',
                                'id' => (string) $application->getKey(),
                            ],
                        ],
                        'terms' => [
                            'data' => [
                                [
                                    'type' => 'terms',
                                    'id' => (string) $term,
                                ],
                            ],
                        ],
                    ],
                ])
                ->assertStatus(201);
        }

        $actualCommittedTerms = $application->getCommittedTermsFromGroupSlug('pepper-asset-submission');

        $this->assertEquals(2, $application->commitments->count());
        $this->assertEqualsCanonicalizing($terms->pluck('slug')->toArray(), $actualCommittedTerms->toArray());
        $this->assertEqualsCanonicalizing(
            [
                'privacyFlag' => true,
                'brokerDeclaration' => true,
            ],
            LenderHelpers::getCommitmentTerms($actualCommittedTerms, $terms->pluck('slug')->toArray()));
    }
}
