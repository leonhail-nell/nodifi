<?php

declare(strict_types=1);

use App\Actions\Applications\GenerateApplicationPdf;
use App\Data\Files\FileResult;
use App\Enums\LenderSlug;
use Database\Seeders\Scenarios\CompanyWithPrivateMotorVehicleSale;
use Illuminate\Support\Facades\Storage;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Applications');

describe(GenerateApplicationPdf::class, function () {
    it('generates an application PDF and returns a FileResult', function () {
        Storage::fake();

        $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);

        $result = app(GenerateApplicationPdf::class)->__invoke($application);

        expect($result)->toBeInstanceOf(FileResult::class);

        Storage::assertExists($result->filePath);
    });

    it('returns a non-empty pdfData array', function () {
        Storage::fake();

        $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);

        $result = app(GenerateApplicationPdf::class)->__invoke($application);

        expect($result->pdfData)->not->toBeEmpty();
    });

    it('returns a file url', function () {
        Storage::fake();

        $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);

        $result = app(GenerateApplicationPdf::class)->__invoke($application);

        expect($result->fileUrl)->toBeString()->not->toBeEmpty();
    });
});
