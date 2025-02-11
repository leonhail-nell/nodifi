<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\Requests\Consumer\SubmitApplicationRequest;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Occupancy;
use App\Models\Application\Reference;
use App\Nodifi\Enum\Values\Frequency;
use Database\Seeders\Tests\Applications\Consumer\FinanceOneSeeder;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\HasPayloads;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    HasPayloads::class,
    MocksSnowflakes::class,
)->group('Lenders', 'SubmitApplication', 'SubmitApplicationRequests');

beforeEach(function () {
    $this->travelTo('2023-05-08');

    $this->seed(FinanceOneSeeder::class);

    Storage::fake();
});

afterEach(fn () => $this->travelBack());

it('builds request from application asset', function () {
    $application = Application::firstWhere('guid', FinanceOneSeeder::APPLICATION_SECURED_FINANCE_ONE);

    $application->getPrimaryPerson()->update([
        'first_name' => 'Platinum',
    ]);

    financeOneApplicationRequestFromApplication(SubmitApplicationRequest::class, $application, 'fc9ff1c5-c188-4b97-ab0d-2294d9c14d2b');
});

it('builds request from application with self employed without payg', function () {
    $application = Application::firstWhere('guid', FinanceOneSeeder::APPLICATION_SECURED_FINANCE_ONE);
    $application->incomes()->delete();

    $application->getPrimaryPerson()->update([
        'first_name' => 'Platinum',
    ]);

    $application->getPrimaryPerson()->incomes()->save(
        Income::factory()->currentSelfEmployed()->create([
            'income_period' => (string) Frequency::monthly(),
            'job_title' => 'Dev',
            'start_date' => '2018-08-01',
            'end_date' => null,
            'business_name' => 'Buss',
            'nature_of_business' => 'IT',
            'abn' => '89105230019',
        ])
    )->application()->associate($application)->save();

    // Reference
    $application->references()->save(
        Reference::factory()->accountant()->create()
    );

    financeOneApplicationRequestFromApplication(SubmitApplicationRequest::class, $application, 'fc9ff1c5-c188-4b97-ab0d-2294d9c14d2b');
});

it('builds request from application with current payg without other income', function () {
    $application = Application::firstWhere('guid', FinanceOneSeeder::APPLICATION_SECURED_FINANCE_ONE);
    $application->incomes()->delete();

    $application->getPrimaryPerson()->update([
        'first_name' => 'Platinum',
    ]);

    $income = $application->getPrimaryPerson()->incomes()->save(
        Income::factory()->currentPaygEmployment()->create([
            'employment_contact_person' => 'Nodifi Man',
        ])
    );

    $income->application()->associate($application)->save();

    Address::factory()->create([
        'street_number' => '6',
        'street_name' => 'Halton',
        'street_type' => 'St',
        'suburb' => 'Balcatta',
        'state' => 'Western Australia',
        'postcode' => '6021',
        'country' => 'Australia',
    ])->incomes()->save($income);

    financeOneApplicationRequestFromApplication(SubmitApplicationRequest::class, $application, 'fc9ff1c5-c188-4b97-ab0d-2294d9c14d2b');
});

it('builds request from application with unemployed income', function () {
    $application = Application::firstWhere('guid', FinanceOneSeeder::APPLICATION_SECURED_FINANCE_ONE);
    $application->incomes()->delete();

    $application->getPrimaryPerson()->update([
        'first_name' => 'Platinum',
    ]);

    $application->getPrimaryPerson()->incomes()->save(
        Income::factory()->secondarySuperannuation()->create([
            'income_period' => (string) Frequency::monthly(),
            'start_date' => '2018-08-01',
            'end_date' => null,
        ])
    )->application()->associate($application)->save();

    financeOneApplicationRequestFromApplication(SubmitApplicationRequest::class, $application, 'fc9ff1c5-c188-4b97-ab0d-2294d9c14d2b');
});

it('builds request from application with current residential only', function () {
    $application = Application::firstWhere('guid', FinanceOneSeeder::APPLICATION_SECURED_FINANCE_ONE);
    $application->getPrimaryPerson()->occupancies()->delete();

    $application->getPrimaryPerson()->update([
        'first_name' => 'Platinum',
    ]);

    $currentOccupancy = $application->getPrimaryPerson()->occupancies()->save(
        Occupancy::factory()->ownerOccupied()->current()->create([
            'start_date' => Date::parse('2022-01-01'),
            'occupancy_situation' => 'Current',
            'lender' => [
                'financeOne' => [
                    'numberOfIndividualOnLease' => 2,
                ],
            ],
        ])
    );

    $currentOccupancy->application()->associate($application)->save();

    $currentAddress = $application->addresses()->save(
        Address::factory()->create([
            'street_number' => '6',
            'street_name' => 'Halton',
            'street_type' => 'St',
            'suburb' => 'Balcatta',
            'state' => 'Western Australia',
            'postcode' => '6021',
            'country' => 'Australia',
        ])
    );

    $currentAddress->occupancies()->save($currentOccupancy);

    financeOneApplicationRequestFromApplication(SubmitApplicationRequest::class, $application, 'fc9ff1c5-c188-4b97-ab0d-2294d9c14d2b');
});

it('builds request from application with residential situation renter', function () {
    $application = Application::firstWhere('guid', FinanceOneSeeder::APPLICATION_SECURED_FINANCE_ONE);
    $application->getPrimaryPerson()->occupancies()->delete();

    $application->getPrimaryPerson()->update([
        'first_name' => 'Platinum',
    ]);

    $currentOccupancy = $application->getPrimaryPerson()->occupancies()->save(
        Occupancy::factory()->rentingAgent()->current()->create([
            'start_date' => Date::parse('2022-01-01'),
            'occupancy_situation' => 'Current',
            'lender' => [
                'financeOne' => [
                    'numberOfIndividualOnLease' => 2,
                ],
            ],
        ])
    );

    $currentOccupancy->application()->associate($application)->save();

    $currentAddress = $application->addresses()->save(
        Address::factory()->create([
            'street_number' => '6',
            'street_name' => 'Halton',
            'street_type' => 'St',
            'suburb' => 'Balcatta',
            'state' => 'Western Australia',
            'postcode' => '6021',
            'country' => 'Australia',
        ])
    );

    $currentAddress->occupancies()->save($currentOccupancy);

    $currentAddress->references()->save(
        Reference::factory()->landlord()->make()
    )->application()->associate($application)->save();

    financeOneApplicationRequestFromApplication(SubmitApplicationRequest::class, $application, 'fc9ff1c5-c188-4b97-ab0d-2294d9c14d2b');
});

it('correctly gets x api key from default headers', function () {
    $application = Application::firstWhere('guid', FinanceOneSeeder::APPLICATION_SECURED_FINANCE_ONE);

    $request = new SubmitApplicationRequest(
        $application->lenderSubmission,
        'fdbe8593-959d-45a8-b686-7578a53ee966',
    );

    $this->assertSame($request->defaultHeaders()['x-api-key'], config('services.finance-one.nodifi.x-api-key'));
});
