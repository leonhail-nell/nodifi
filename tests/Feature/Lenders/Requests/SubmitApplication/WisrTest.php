<?php

declare(strict_types=1);

use App\Lenders\Integrations\Wisr\Requests\DraftLoanApplicationRequest;
use App\Lenders\Integrations\Wisr\Requests\RequestRateEstimateRequest;
use App\Models\Application\Application;
use Database\Seeders\Tests\Applications\Consumer\WisrSeeder;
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

    $this->seed(WisrSeeder::class);

    Storage::fake();
});

it('builds request from application personal', function (): void {
    $application = Application::firstWhere('guid', WisrSeeder::APPLICATION_UNSECURED_WISR);
    $application->getPrimaryPerson()->update([
        'first_name' => 'Platinum',
    ]);

    $application->secondaryPerson()->incomes->first()->update([
        'net_monthly_amount' => 10000,
        'overtime_pay_monthly_net' => 0,
        'bonus_monthly_net' => 0,
        'commission_monthly_net' => 0,
        'work_allowance_net_monthly' => 0,
    ]);

    wisrRateEstimateRequestFromApplication($application);
    wisrApplicationRequestFromApplication($application);
});

it('builds request from application asset', function (): void {
    $application = Application::firstWhere('guid', WisrSeeder::APPLICATION_SECURED_WISR);
    $application->getPrimaryPerson()->update([
        'first_name' => 'Platinum',
        'number_of_dependants' => 12,
    ]);

    $application->secondaryPerson()->incomes->first()->update([
        'net_monthly_amount' => 10000,
        'overtime_pay_monthly_net' => 0,
        'bonus_monthly_net' => 0,
        'commission_monthly_net' => 0,
        'work_allowance_net_monthly' => 0,
    ]);

    wisrRateEstimateRequestFromApplication($application);
    wisrApplicationRequestFromApplication($application);
});

it('builds request from application personal no business', function (): void {
    $application = Application::firstWhere('guid', WisrSeeder::APPLICATION_UNSECURED_WISR);
    $application->getPrimaryPerson()->update([
        'first_name' => 'Platinum',
    ]);

    $application->secondaryPerson()->incomes->first()->update([
        'net_monthly_amount' => 10000,
        'overtime_pay_monthly_net' => 0,
        'bonus_monthly_net' => 0,
        'commission_monthly_net' => 0,
        'work_allowance_net_monthly' => 0,
    ]);
    $application->businesses()->delete();

    wisrRateEstimateRequestFromApplication($application);
    wisrApplicationRequestFromApplication($application);
});

it('builds request from application personal no primary business', function (): void {
    $application = Application::firstWhere('guid', WisrSeeder::APPLICATION_UNSECURED_WISR);
    $application->getPrimaryPerson()->update([
        'first_name' => 'Platinum',
    ]);

    $application->secondaryPerson()->incomes->first()->update([
        'net_monthly_amount' => 10000,
        'overtime_pay_monthly_net' => 0,
        'bonus_monthly_net' => 0,
        'commission_monthly_net' => 0,
        'work_allowance_net_monthly' => 0,
    ]);
    $application->primaryBusiness()->delete();

    wisrRateEstimateRequestFromApplication($application);
    wisrApplicationRequestFromApplication($application);
});

it('builds request from application personal no previous address', function (): void {
    $application = Application::firstWhere('guid', WisrSeeder::APPLICATION_UNSECURED_WISR);
    $application->getPrimaryPerson()->update([
        'first_name' => 'Platinum',
    ]);
    $application
        ->lenderSubmission
        ->application
        ->getPrimaryPerson()
        ->occupancies
        ->sortBy('start_date')
        ->firstWhere('occupancy_situation', '<>', 'Current')
        ->delete();

    $application->secondaryPerson()->incomes->first()->update([
        'net_monthly_amount' => 10000,
        'overtime_pay_monthly_net' => 0,
        'bonus_monthly_net' => 0,
        'commission_monthly_net' => 0,
        'work_allowance_net_monthly' => 0,
    ]);

    wisrRateEstimateRequestFromApplication($application);
    wisrApplicationRequestFromApplication($application);
});

it('builds rate estimate request from application personal no expenses', function (): void {
    $application = Application::firstWhere('guid', WisrSeeder::APPLICATION_UNSECURED_WISR);
    $application->getPrimaryPerson()->update([
        'first_name' => 'Platinum',
    ]);
    $application->expenses->first->isLivingExpense()->livingExpenses()->delete();
    $application->expenses()->delete();

    wisrRateEstimateRequestFromApplication($application);
});

function wisrApplicationRequestFromApplication(Application $application)
{
    $request = new DraftLoanApplicationRequest(
        $application->lenderSubmission,
        'test-wisr-application-id',
        'test-offer-id'
    );

    expect($request->body()->all())->toMatchSnapshot();
}

function wisrRateEstimateRequestFromApplication(Application $application)
{
    $request = new RequestRateEstimateRequest($application->lenderSubmission);

    expect($request->body()->all())->toMatchSnapshot();
}
