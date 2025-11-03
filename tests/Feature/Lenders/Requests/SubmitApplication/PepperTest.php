<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\Requests\Consumer\SubmitApplicationRequest;
use App\Models\Application\Application;
use Database\Seeders\Tests\Applications\Consumer\PepperSeeder;
use Illuminate\Support\Arr;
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

    $this->seed(PepperSeeder::class);

    Storage::fake();
});

it('builds request from application asset', function (): void {
    $application = Application::firstWhere('guid', PepperSeeder::APPLICATION_SECURED_PEPPER);

    pepperApplicationRequestFromApplication($application);
});

function pepperApplicationRequestFromApplication(Application $application)
{
    $request = new SubmitApplicationRequest($application->lenderSubmission);

    $data = Arr::except(
        $request->body()->all(),
        [
            'additionalIndividualApplicant.addresses.currentAddress.addressId',
            'additionalIndividualApplicant.addresses.previousAddress.0.addressId',
            'additionalIndividualApplicant.applicantId',
            'additionalIndividualApplicant.employments.0.employmentId',
            'additionalIndividualApplicant.employments.0.employer.address.addressId',
            'primaryIndividualApplicant.addresses.currentAddress.addressId',
            'primaryIndividualApplicant.addresses.previousAddress.0.addressId',
            'primaryIndividualApplicant.applicantId',
            'primaryIndividualApplicant.employments.0.employmentId',
            'primaryIndividualApplicant.employments.1.employmentId',
            'primaryIndividualApplicant.employments.2.employmentId',
            'primaryIndividualApplicant.employments.0.employer.address.addressId',
            'primaryIndividualApplicant.employments.1.employer.address.addressId',
            'primaryIndividualApplicant.employments.2.employer.address.addressId',
            'serviceability.income.0.incomeId',
            'serviceability.income.1.incomeId',
            'serviceability.income.2.incomeId',
            'serviceability.applicantAssets.0.applicantAssetId',
            'serviceability.applicantAssets.1.applicantAssetId',
            'serviceability.applicantAssets.2.applicantAssetId',
            'serviceability.liabilities.0.liabilityId',
            'serviceability.liabilities.1.liabilityId',
            'serviceability.liabilities.2.liabilityId',
            'assets.0.hin',
            'assets.0.hours',
            'assets.0.serialNumber',
        ]
    );

    expect($data)->toMatchSnapshot();
}
