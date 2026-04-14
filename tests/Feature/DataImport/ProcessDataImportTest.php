<?php

declare(strict_types=1);

use App\DataImport\Actions\ProcessDataImport;
use App\DataImport\Exports\DataImportTemplateExport;
use App\DataImport\Imports\DataImportReader;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Purchase;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->actor = $this->resolveActor('user');
    $this->group = Group::factory()->newcrm()->create();
    Excel::store(new DataImportTemplateExport(), 'test-import.xlsx', 'local');
    $this->filePath = Storage::disk('local')->path('test-import.xlsx');
});

afterEach(function () {
    Storage::disk('local')->delete('test-import.xlsx');
});

/**
 * Fill sheets in the template with associative test data keyed by header name.
 *
 * @param  array<string, list<array<string, mixed>>>  $sheets
 */
function createTestImportFile(string $filePath, array $sheets = []): void
{
    $spreadsheet = IOFactory::load($filePath);

    foreach ($sheets as $sheetName => $rows) {
        $sheet = $spreadsheet->getSheetByName($sheetName);

        if (is_null($sheet)) {
            continue;
        }

        // Read the header row to build a name → column-index map
        $headerMap = [];

        foreach ($sheet->getRowIterator(1, 1) as $headerRow) {
            foreach ($headerRow->getCellIterator() as $cell) {
                $value = $cell->getValue();

                if (filled($value)) {
                    $headerMap[(string) $value] = $cell->getColumn();
                }
            }
        }

        foreach ($rows as $rowIndex => $row) {
            foreach ($row as $header => $value) {
                $col = $headerMap[$header] ?? null;

                if (is_null($col)) {
                    continue;
                }

                $sheet->setCellValue($col.($rowIndex + 2), $value);
            }
        }
    }

    $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
    $writer->save($filePath);
}

describe(ProcessDataImport::class, function () {
    it('imports individuals from the spreadsheet', function () {
        createTestImportFile($this->filePath, [
            'Individuals' => [
                ['external_reference' => 'IND-001', 'first_name' => 'John', 'middle_name' => 'William', 'last_name' => 'Smith', 'preferred_name' => 'Johnny', 'email' => 'john@example.com', 'phone' => '0412345678', 'date_of_birth' => '1985-06-15', 'gender' => 'Male', 'is_sole_trader' => 'No'],
                ['external_reference' => 'IND-002', 'first_name' => 'Jane', 'last_name' => 'Doe', 'email' => 'jane@example.com', 'date_of_birth' => '1990-03-20', 'gender' => 'Female'],
            ],
        ]);

        $processor = app(ProcessDataImport::class);
        $result = $processor->__invoke(DataImportReader::fromFile($this->filePath), $this->actor, $this->group);

        expect($result->individualsCreated)->toBe(2);
        expect($result->hasErrors())->toBeFalse();

        $john = Individual::where('external_id', 'IND-001')->first();
        expect($john)->not->toBeNull();
        expect($john->first_name)->toBe('John');
        expect($john->middle_name)->toBe('William');
        expect($john->last_name)->toBe('Smith');
        expect($john->email)->toBe('john@example.com');
        expect($john->owning_user_id)->toBe($this->actor->id);
        expect($john->owning_broker_group_id)->toBe($this->group->id);
    });

    it('imports organisations from the spreadsheet', function () {
        createTestImportFile($this->filePath, [
            'Organisations' => [
                ['external_reference' => 'ORG-001', 'type' => 'Company', 'legal_name' => 'Smith Holdings Pty Ltd', 'business_name' => 'Smith Holdings', 'abn' => '12345678901', 'acn' => '123456789'],
            ],
        ]);

        $processor = app(ProcessDataImport::class);
        $result = $processor->__invoke(DataImportReader::fromFile($this->filePath), $this->actor, $this->group);

        expect($result->organisationsCreated)->toBe(1);
        expect($result->hasErrors())->toBeFalse();

        $org = Organisation::where('external_id', 'ORG-001')->first();
        expect($org)->not->toBeNull();
        expect($org->legal_name)->toBe('Smith Holdings Pty Ltd');
        expect($org->business_name)->toBe('Smith Holdings');
        expect($org->abn)->toBe('12345678901');
    });

    it('imports applications with loans from the spreadsheet', function () {
        createTestImportFile($this->filePath, [
            'Applications' => [
                ['external_reference' => 'APP-001', 'enquiry_reference' => 'ENQ-12345', 'name' => 'Smith Vehicle Finance', 'description' => 'New ute for farm', 'type' => 'Individual', 'status' => 'New', 'loan_type' => 'Asset Finance', 'loan_amount' => 55000, 'loan_term' => 60, 'balloon_amount' => 10000, 'deposit' => 5000],
            ],
        ]);

        $processor = app(ProcessDataImport::class);
        $result = $processor->__invoke(DataImportReader::fromFile($this->filePath), $this->actor, $this->group);

        expect($result->applicationsCreated)->toBe(1);
        expect($result->hasErrors())->toBeFalse();

        $app = Application::where('source_external_reference', 'APP-001')->first();
        expect($app)->not->toBeNull();
        expect($app->enquiry_reference)->toBe('ENQ-12345');
        expect($app->name)->toBe('Smith Vehicle Finance');
        expect($app->owner_user_id)->toBe($this->actor->id);

        $loan = $app->loan;
        expect($loan)->not->toBeNull();
        expect((float) $loan->quoted_naf)->toBe(55000.0);
        expect($loan->quoted_term_months)->toBe(60);
    });

    it('reports errors for rows missing required fields', function () {
        createTestImportFile($this->filePath, [
            'Individuals' => [
                ['first_name' => 'John', 'last_name' => 'Smith'], // Missing external_reference
                ['external_reference' => 'IND-002', 'last_name' => 'Doe'], // Missing first_name
            ],
        ]);

        $processor = app(ProcessDataImport::class);
        $result = $processor->__invoke(DataImportReader::fromFile($this->filePath), $this->actor, $this->group);

        expect($result->individualsCreated)->toBe(0);
        expect($result->hasErrors())->toBeTrue();
        expect($result->errors)->toHaveCount(2);
    });

    it('imports purchases linked to applications', function () {
        createTestImportFile($this->filePath, [
            'Applications' => [
                ['external_reference' => 'APP-001', 'name' => 'Test App', 'type' => 'Individual', 'status' => 'New', 'loan_type' => 'Asset Finance', 'loan_amount' => 55000, 'loan_term' => 60],
            ],
            'Purchases' => [
                ['application_external_reference' => 'APP-001', 'type' => 'Motor Vehicle', 'description' => '2025 Toyota HiLux SR5', 'purchase_price' => 65000, 'cash_deposit' => 5000, 'trade_in_amount' => 15000, 'trade_in_description' => '2018 Ford Ranger', 'condition' => 'New', 'year_of_manufacture' => 2025, 'make' => 'Toyota', 'model' => 'HiLux', 'variant' => 'SR5'],
            ],
        ]);

        $processor = app(ProcessDataImport::class);
        $result = $processor->__invoke(DataImportReader::fromFile($this->filePath), $this->actor, $this->group);

        expect($result->applicationsCreated)->toBe(1);
        expect($result->purchasesCreated)->toBe(1);
        expect($result->hasErrors())->toBeFalse();

        $app = Application::where('source_external_reference', 'APP-001')->first();
        $purchase = Purchase::where('application_id', $app->id)->first();
        expect($purchase)->not->toBeNull();
        expect($purchase->make)->toBe('Toyota');
        expect($purchase->model)->toBe('HiLux');
        expect((float) $purchase->purchase_price)->toBe(65000.0);
    });

    it('links individuals and organisations to applications as people and businesses', function () {
        createTestImportFile($this->filePath, [
            'Individuals' => [
                ['external_reference' => 'IND-001', 'first_name' => 'John', 'last_name' => 'Smith'],
                ['external_reference' => 'IND-002', 'first_name' => 'Jane', 'last_name' => 'Doe'],
            ],
            'Organisations' => [
                ['external_reference' => 'ORG-001', 'type' => 'Company', 'legal_name' => 'Smith Holdings Pty Ltd'],
            ],
            'Applications' => [
                ['external_reference' => 'APP-001', 'name' => 'Test App', 'type' => 'Business', 'status' => 'New', 'loan_type' => 'Asset Finance', 'loan_amount' => 55000, 'loan_term' => 60],
            ],
            'People' => [
                ['application_external_reference' => 'APP-001', 'individual_external_reference' => 'IND-001', 'role' => 'Director', 'parent_external_reference' => 'ORG-001'],
                ['application_external_reference' => 'APP-001', 'individual_external_reference' => 'IND-002', 'role' => 'Guarantor'],
            ],
            'Businesses' => [
                ['application_external_reference' => 'APP-001', 'organisation_external_reference' => 'ORG-001', 'role' => 'Applicant'],
            ],
        ]);

        $processor = app(ProcessDataImport::class);
        $result = $processor->__invoke(DataImportReader::fromFile($this->filePath), $this->actor, $this->group);

        expect($result->individualsCreated)->toBe(2);
        expect($result->organisationsCreated)->toBe(1);
        expect($result->applicationsCreated)->toBe(1);
        expect($result->businessesLinked)->toBe(1);
        expect($result->peopleLinked)->toBe(2);
        expect($result->hasErrors())->toBeFalse();

        $app = Application::where('source_external_reference', 'APP-001')->first();
        expect($app->people)->toHaveCount(2);
        expect($app->businesses)->toHaveCount(1);
    });

    it('provides a summary of the import', function () {
        createTestImportFile($this->filePath, [
            'Individuals' => [
                ['external_reference' => 'IND-001', 'first_name' => 'John', 'last_name' => 'Smith'],
            ],
        ]);

        $processor = app(ProcessDataImport::class);
        $result = $processor->__invoke(DataImportReader::fromFile($this->filePath), $this->actor, $this->group);

        expect($result->summary())->toContain('1 individuals');
    });
});
