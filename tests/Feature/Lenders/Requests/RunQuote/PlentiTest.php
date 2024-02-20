<?php

declare(strict_types=1);

use App\Lenders\Integrations\Plenti\Requests\RunQuoteRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ResidentialSituation;
use Database\Seeders\Tests\Applications\Consumer\PlentiSeeder;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\HasPayloads;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    HasPayloads::class,
)->group('Lenders', 'RunQuote', 'RunQuoteRequests');

beforeEach(function () {
    $this->travelTo('2023-07-01');

    $this->seed(PlentiSeeder::class);

    Storage::fake();
});

it('builds request from application personal', function (): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_UNSECURED_PLENTI);

    $request = new RunQuoteRequest($application);

    expect($request->body()->all())->toMatchSnapshot();
});

it('correctly set housing ownership status for run quote request', function (
    callable $residentialSituation,
    string $expected,
): void {
    $application = Application::firstWhere('guid', PlentiSeeder::APPLICATION_UNSECURED_PLENTI);
    $application->primaryApplicant()->occupancies->first->isCurrent()->update([
        'residential_situation' => (string) $residentialSituation(),
    ]);

    $request = new RunQuoteRequest($application);

    $this->assertSame($expected, data_get($request->body()->all(), 'housing.ownershipStatus'));
})->with('residentialSituationProvider');

dataset('residentialSituationProvider', function () {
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
});
