<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\ServicingCalculator;

use App\Actions\ServicingCalculator\CalculateServiceability;
use App\Data\ServicingCalculator\LenderData;
use App\Http\Requests\LoanServiceabilityRequest;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Spatie\LaravelData\DataCollection;
use Tests\Concerns\HasNodifiKnowledge;
use Tests\TenantedTestCase;

#[Group('ServicingCalculator')]
class CalculateServiceabilityTest extends TenantedTestCase
{
    use HasNodifiKnowledge;

    public static function itCalculatesFromRequestProvider(): iterable
    {
        yield 'Calculate for a single applicant' => [
            [
                'applicants' => 1,
                'relationship_status' => 'Single',
                'dependant_count' => 0,
                'residential_status' => 'Employer Provided',
                'state' => 'SA',
                'accommodation_expense' => null,
                'credit_card_limit' => null,
                'other_liability_expenses' => null,
                'general_living_declared' => 300,
                'net_monthly_total_income_primary_applicant' => 1000,
                'net_monthly_total_income_secondary_applicant' => null,
                'new_commitment_monthly_payment' => 300,
            ],
        ];

        yield 'Will calculate for multiple applicants w/ income' => [
            [
                'applicants' => 2,
                'relationship_status' => 'Single',
                'dependant_count' => 0,
                'residential_status' => 'Employer Provided',
                'state' => 'SA',
                'accommodation_expense' => null,
                'credit_card_limit' => null,
                'other_liability_expenses' => null,
                'general_living_declared' => 300,
                'net_monthly_total_income_primary_applicant' => 1000,
                'net_monthly_total_income_secondary_applicant' => 1000,
                'new_commitment_monthly_payment' => 300,
            ],
        ];

        yield 'Applicant with a non-borrowing spouse' => [
            [
                'applicants' => 1,
                'relationship_status' => 'Partnered',
                'dependant_count' => 0,
                'residential_status' => 'Employer Provided',
                'state' => 'SA',
                'accommodation_expense' => null,
                'credit_card_limit' => null,
                'other_liability_expenses' => null,
                'general_living_declared' => 300,
                'net_monthly_total_income_primary_applicant' => 1000,
                'new_commitment_monthly_payment' => 300,
            ],
        ];
    }

    #[DataProvider('itCalculatesFromRequestProvider')]
    #[Test]
    public function it_returns_lender_results(array $payload): void
    {
        $user = $this->resolveActor('admin');
        $this->app->bind('request',
            fn () => Request::create('/', 'POST', $payload)->setUserResolver(fn () => $user)
        );
        $request = $this->app->get(LoanServiceabilityRequest::class);
        $results = $this->app->get(CalculateServiceability::class)->__invoke($request);
        $this->assertInstanceOf(DataCollection::class, $results);
        $this->assertEquals(14, $results->count());
        $this->assertContainsOnlyInstancesOf(LenderData::class, $results);
    }
}
