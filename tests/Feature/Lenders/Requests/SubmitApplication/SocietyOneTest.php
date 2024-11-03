<?php

declare(strict_types=1);

use App\Lenders\Integrations\SocietyOne\DataTransferObjects\Applicant;
use App\Lenders\Integrations\SocietyOne\DataTransferObjects\SubmitApplication;
use App\Lenders\Integrations\SocietyOne\Requests\SubmitApplicationQuoteRequest;
use App\Lenders\Integrations\SocietyOne\Requests\SubmitApplicationRequest as SocietyOneSubmitApplicationRequest;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use Database\Seeders\Tests\Applications\Consumer\SocietyOneSeeder;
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
    $this->travelTo('2022-11-01');

    $this->seed(SocietyOneSeeder::class);

    Storage::fake();
});

it('builds request from application unsecured', function (): void {
    $application = Application::firstWhere('guid', SocietyOneSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);

    societyOneApplicationRequestFromApplication($application);
    societyOneApplicationQuoteRequestFromApplication($application);
});

it('builds request from application personal no business', function (): void {
    $application = Application::firstWhere('guid', SocietyOneSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);
    $application->businesses()->delete();

    societyOneApplicationRequestFromApplication($application);
    societyOneApplicationQuoteRequestFromApplication($application);
});

it('builds request from application personal no primary business', function (): void {
    $application = Application::firstWhere('guid', SocietyOneSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);
    $application->lenderSubmission->application->primaryBusiness()->delete();

    societyOneApplicationRequestFromApplication($application);
    societyOneApplicationQuoteRequestFromApplication($application);
});

it('builds request from application personal no liabilities', function (): void {
    $application = Application::firstWhere('guid', SocietyOneSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);
    $application->liabilities()->delete();

    societyOneApplicationRequestFromApplication($application);
    societyOneApplicationQuoteRequestFromApplication($application);
});

it('builds request from application personal no previous address', function (): void {
    $application = Application::firstWhere('guid', SocietyOneSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);

    $application
        ->getPrimaryPerson()
        ->occupancies()
        ->where('occupancy_situation', '<>', 'Current')
        ->delete();

    societyOneApplicationRequestFromApplication($application);
    societyOneApplicationQuoteRequestFromApplication($application);
});

it('builds request from application personal with to be paid out liabilities', function (): void {
    $application = Application::firstWhere('guid', SocietyOneSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);

    expect(($primary = $application->primaryApplicant())->liabilities)->toHaveCount(3);
    expect($primary->liabilities->filter->isToBePaidOut())->toHaveCount(1);
    expect($primary->liabilities->reject->isToBePaidOut())->toHaveCount(2);

    $liability1 = $primary->liabilities()->save(
        Liability::factory()->creditCard()->create([
            'amount_owing' => '1000',
            'to_be_paid_out' => 'No',
        ])
    );
    $expense1 = $primary->expenses()->save(
        Expense::factory()->creditCard()->create()
    );
    $liability1->expenses()->save($expense1);
    $application->liabilities()->save($liability1);
    $application->expenses()->save($expense1);

    tap($primary->refresh(), function ($person) {
        expect($person->liabilities)->toHaveCount(4);
        expect($person->liabilities->filter->isToBePaidOut())->toHaveCount(1);
        expect($person->liabilities->reject->isToBePaidOut())->toHaveCount(3);

        $data = SubmitApplication::fromModel($person->application, 'test-quote-id')->toArray();

        expect($data['debts'])->toHaveCount(1);
    });
});

it('builds request from application personal without drivers license', function (): void {
    $application = Application::firstWhere('guid', SocietyOneSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);

    $application->primaryApplicant()->update([
        'drivers_licence_number' => null,
    ]);

    $data = Applicant::fromModel($application)->toArray();

    expect($data)->driverLicenseNumber->toBeNull();
});

function societyOneApplicationRequestFromApplication(Application $application)
{
    $request = new SocietyOneSubmitApplicationRequest(
        $application->lenderSubmission,
        'test-quote-id'
    );

    expect($request->body()->all())->toMatchSnapshot();
}

function societyOneApplicationQuoteRequestFromApplication(Application $application)
{
    $request = new SubmitApplicationQuoteRequest(
        $application->lenderSubmission
    );

    expect($request->body()->all())->toMatchSnapshot();
}
