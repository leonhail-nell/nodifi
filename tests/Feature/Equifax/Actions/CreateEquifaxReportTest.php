<?php

declare(strict_types=1);

use App\Equifax\Actions\CreateEquifaxReport;
use App\Equifax\Data\Requests\PpsrFormInput;
use App\Equifax\Enums\CollateralClass;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\SearchMethod;
use App\Equifax\Enums\SerialNumberType;
use App\Equifax\Enums\Status;
use App\Jobs\SubmitPpsr;
use Illuminate\Support\Facades\Queue;
use Tests\TenantedTestCase;

use function Pest\Laravel\withoutExceptionHandling;

uses(
    TenantedTestCase::class,
)->group('Equifax');

describe(CreateEquifaxReport::class, function () {
    beforeEach(function () {
        $this->action = app(CreateEquifaxReport::class);
    });

    it('can create an standalone ppsr equifax report and submit the correct job', function () {
        Queue::fake([
            SubmitPpsr::class,
        ]);

        $report = $this->action->__invoke(
            reportType: ReportType::PpsrSearch,
            owner: $user = $this->resolveActor('group_app_manager'),
            request: new PpsrFormInput(
                searchTerm: 'test-serial-number',
                serialNumberType: SerialNumberType::MotorVehicleManufacturersNumber,
                searchMethod: SearchMethod::SerialNumber,
                collateralClass: CollateralClass::MotorVehicle,
                validateVin: false,
            ),
            name: 'Motor Vehicle',
            description: 'Test description',
        );

        expect($report)
            ->toBeInstanceOf(\App\Models\Application\EquifaxReport::class)
            ->id->not->toBeNull()
            ->user_id->toBe($user->id)
            ->group_id->toBe($user->default_group_id)
            ->report_type->toBe(ReportType::PpsrSearch)
            ->price->toFloat()->toBe(ReportType::PpsrSearch->toProduct()->price()->toFloat())
            ->name->toBe('Motor Vehicle')
            ->description->toBe('Test description')
            ->status->toBe(Status::Pending)
            ->form_request->toBe([
                'validateVIN' => false,
                'searchTerm' => 'test-serial-number',
                'numberType' => 'MotorVehicleManufacturersNumber',
                'searchMethod' => 'Serial Number',
                'collateralClass' => 'MotorVehicle',
            ]);

        Queue::assertPushed(SubmitPpsr::class);
    });

    it('will throw and error if the provided report type can not be submitted', function () {
        withoutExceptionHandling();

        $this->action->__invoke(
            reportType: ReportType::CompanyFileComprehensive,
            owner: $user = $this->resolveActor('group_app_manager'),
            request: new PpsrFormInput(
                searchTerm: 'test-serial-number',
                serialNumberType: null,
                collateralClass: null,
                validateVin: false,
                searchMethod: SearchMethod::RegistrationNumber,
            ),
            description: 'Test description',
        );
    })->throws(RuntimeException::class);
});
