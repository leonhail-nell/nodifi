<?php

declare(strict_types=1);

use App\DataImport\Exports\DataImportTemplateExport;
use App\DataImport\Exports\Sheets\LookupsSheet;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    $this->path = 'test-data-import-template.xlsx';
    Excel::store(new DataImportTemplateExport(), $this->path, 'local');
    $this->spreadsheet = IOFactory::load(Storage::disk('local')->path($this->path));
});

afterEach(function () {
    Storage::disk('local')->delete($this->path);
});

describe(DataImportTemplateExport::class, function () {
    it('generates an XLSX with the expected sheets', function () {
        $sheetNames = $this->spreadsheet->getSheetNames();

        expect($sheetNames)->toContain('Individuals');
        expect($sheetNames)->toContain('Organisations');
        expect($sheetNames)->toContain('Applications');
        expect($sheetNames)->toContain('People');
        expect($sheetNames)->toContain('Businesses');
        expect($sheetNames)->toContain('Purchases');
        expect($sheetNames)->toContain('Lookups');
    });

    it('has the correct headers on the Individuals sheet', function () {
        $sheet = $this->spreadsheet->getSheetByName('Individuals');
        $headers = [];

        foreach ($sheet->getRowIterator(1, 1) as $row) {
            foreach ($row->getCellIterator() as $cell) {
                if (filled($cell->getValue())) {
                    $headers[] = $cell->getValue();
                }
            }
        }

        expect($headers)->toBe([
            'external_reference', 'first_name', 'middle_name', 'last_name',
            'preferred_name', 'email', 'phone', 'date_of_birth',
            'gender', 'marital_status', 'is_sole_trader', 'abn', 'business_name',
            'street_address', 'city', 'postcode', 'state',
            'mailing_street', 'mailing_city', 'mailing_state', 'mailing_postcode', 'mailing_country',
            'is_introducer', 'marketing_tags',
        ]);
    });

    it('has the correct headers on the Organisations sheet', function () {
        $sheet = $this->spreadsheet->getSheetByName('Organisations');
        $headers = [];

        foreach ($sheet->getRowIterator(1, 1) as $row) {
            foreach ($row->getCellIterator() as $cell) {
                if (filled($cell->getValue())) {
                    $headers[] = $cell->getValue();
                }
            }
        }

        expect($headers)->toBe([
            'external_reference', 'type', 'legal_name', 'business_name',
            'abn', 'acn', 'phone', 'website', 'trust_type', 'email',
            'abn_registration_date', 'gst_registration_date',
            'introducer_agreement_type', 'introducer_category',
            'introducer_other_category', 'introducer_primary_email',
            'introducer_secondary_email', 'introducer_bank_account_name',
            'introducer_bank_account_bsb', 'introducer_bank_account_number',
        ]);
    });

    it('has the correct headers on the Applications sheet', function () {
        $sheet = $this->spreadsheet->getSheetByName('Applications');
        $headers = [];

        foreach ($sheet->getRowIterator(1, 1) as $row) {
            foreach ($row->getCellIterator() as $cell) {
                if (filled($cell->getValue())) {
                    $headers[] = $cell->getValue();
                }
            }
        }

        expect($headers)->toBe([
            'external_reference', 'enquiry_reference', 'name', 'description',
            'type', 'status', 'stage', 'loan_type', 'loan_amount', 'loan_term',
            'balloon_amount', 'deposit', 'settlement_date',
            'lender', 'other_lender_name', 'closed_date', 'closed_reason',
            'owner_email', 'referrer_individual_external_reference',
            'referrer_organisation_external_reference',
        ]);
    });

    it('has the correct headers on the People sheet', function () {
        $sheet = $this->spreadsheet->getSheetByName('People');
        $headers = [];

        foreach ($sheet->getRowIterator(1, 1) as $row) {
            foreach ($row->getCellIterator() as $cell) {
                if (filled($cell->getValue())) {
                    $headers[] = $cell->getValue();
                }
            }
        }

        expect($headers)->toBe([
            'application_external_reference', 'individual_external_reference',
            'role', 'parent_external_reference',
            'first_name', 'middle_name', 'last_name', 'preferred_name',
            'email', 'phone', 'date_of_birth', 'gender', 'marital_status',
            'is_sole_trader', 'abn', 'business_name',
            'street_address', 'city', 'postcode', 'state', 'marketing_tags',
            'citizenship', 'drivers_licence_number', 'drivers_licence_state',
            'owner_email',
        ]);
    });

    it('has the correct headers on the Businesses sheet', function () {
        $sheet = $this->spreadsheet->getSheetByName('Businesses');
        $headers = [];

        foreach ($sheet->getRowIterator(1, 1) as $row) {
            foreach ($row->getCellIterator() as $cell) {
                if (filled($cell->getValue())) {
                    $headers[] = $cell->getValue();
                }
            }
        }

        expect($headers)->toBe([
            'application_external_reference', 'organisation_external_reference',
            'role', 'parent_external_reference',
            'type', 'legal_name', 'business_name', 'abn', 'acn',
            'phone', 'website', 'trust_type',
            'abn_registration_date', 'gst_registration_date',
            'nature_of_business', 'owner_email',
        ]);
    });

    it('has the correct headers on the Purchases sheet', function () {
        $sheet = $this->spreadsheet->getSheetByName('Purchases');
        $headers = [];

        foreach ($sheet->getRowIterator(1, 1) as $row) {
            foreach ($row->getCellIterator() as $cell) {
                if (filled($cell->getValue())) {
                    $headers[] = $cell->getValue();
                }
            }
        }

        expect($headers)->toBe([
            'application_external_reference', 'type', 'description',
            'purchase_price', 'cash_deposit', 'trade_in_amount', 'trade_in_description',
            'condition', 'year_of_manufacture', 'make', 'model', 'variant',
            'vin', 'registration_number', 'registration_state', 'odometer',
            'vendor_name', 'vendor_phone', 'vendor_email',
        ]);
    });

    it('has the Lookups sheet hidden', function () {
        $sheet = $this->spreadsheet->getSheetByName('Lookups');

        expect($sheet->getSheetState())->toBe(
            Worksheet::SHEETSTATE_HIDDEN
        );
    });

    it('has data validation on dropdown columns', function () {
        $sheet = $this->spreadsheet->getSheetByName('Individuals');
        $validation = $sheet->getCell('I2')->getDataValidation();

        expect($validation->getType())->toBe(DataValidation::TYPE_LIST);
        expect($validation->getFormula1())->toBe(LookupsSheet::range('Gender'));
    });

    it('generates valid lookup ranges', function () {
        $range = LookupsSheet::range('Gender');

        expect($range)->toMatch('/^Lookups!\$[A-Z]\$2:\$[A-Z]\$\d+$/');
    });
});
