<?php

namespace Tests\Feature\Lenders\Requests\RunQuote;

use App\Lenders\Integrations\Plenti\Requests\RunQuoteRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ResidentialSituation;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\HasPayloads;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group RunQuote
 * @group RunQuoteRequests
 */
class PlentiTest extends TenantedTestCase
{
    use HasPayloads;
    use MatchesSnapshots;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2022-11-01');

        $this->seed(SubmittableConsumerApplicationsTestSeeder::class);

        Storage::fake();
    }

    /** @test */
    public function it_builds_request_from_application_personal(): void
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);

        $request = new RunQuoteRequest($application);

        $this->assertMatchesJsonSnapshot($request->defaultData());
    }

    /**
     * @test
     *
     * @dataProvider residentialSituationProvider
     */
    public function it_correctly_set_housing_ownership_status_for_run_quote_request(
        callable $residentialSituation,
        string $expected
    ): void {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI);
        $application->primaryApplicant()->occupancies->first->isCurrent()->update([
            'residential_situation' => (string) $residentialSituation(),
        ]);

        $request = new RunQuoteRequest($application);

        $this->assertSame($expected, data_get($request->defaultData(), 'housing.ownershipStatus'));
    }

    public function residentialSituationProvider(): iterable
    {
        yield 'Mortgage Owner Occupied' => [
            fn () => ResidentialSituation::mortgageOwnerOccupied(),
            'OwnAHomeWithMortgage',
        ];

        yield 'Own Outright' => [
            fn () => ResidentialSituation::ownOutright(),
            'OwnAHomeWithoutMortgage',
        ];

        yield 'Renter - Agent' => [
            fn () => ResidentialSituation::renterAgent(),
            'TenantWithoutMortgage',
        ];

        yield 'Renter - Private' => [
            fn () => ResidentialSituation::renterPrivate(),
            'TenantWithoutMortgage',
        ];

        yield 'Employer Provided' => [
            fn () => ResidentialSituation::employerProvided(),
            'TenantWithoutMortgage',
        ];

        yield 'Living With Parents' => [
            fn () => ResidentialSituation::livingWithParents(),
            'LivingWithParents',
        ];

        yield 'Boarder' => [
            fn () => ResidentialSituation::boarder(),
            'Boarder',
        ];
    }
}
