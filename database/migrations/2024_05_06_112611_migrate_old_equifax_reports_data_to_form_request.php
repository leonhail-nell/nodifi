<?php

declare(strict_types=1);

use App\Equifax\Enums\AddressType;
use App\Equifax\Enums\FormRequest\CountryCodeType;
use App\Models\Application\EquifaxReport;
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration
{
    public function up(): void
    {
        EquifaxReport::query()
            ->whereNull('form_request')
            ->orWhere('form_request', '')
            ->each(fn (EquifaxReport $report) => $report->update([
                'form_request' => [
                    'firstGivenName' => $report->first_name,
                    'familyName' => $report->last_name,
                    'otherGivenName' => null,
                    'reportType' => $report->score_seeker_report_type?->value,
                    'accountTypeCode' => $report->account_type,
                    'enquiryAmount' => $report->enquiry_amount,
                    'fileNumber' => $report->file_number,
                    'permissionType' => $report->permission_type?->value,
                    'driversLicenceNumber' => null,
                    'gender' => null,
                    'employerName' => null,
                    'currentAddress' => [
                        'unitNumber' => null,
                        'streetNumber' => null,
                        'streetName' => null,
                        'streetType' => null,
                        'suburb' => null,
                        'postcode' => null,
                        'state' => null,
                        'countryCode' => CountryCodeType::Australia->value,
                        'type' => AddressType::Current->value,
                    ],
                    'previousAddress' => [
                        'unitNumber' => null,
                        'streetNumber' => null,
                        'streetName' => null,
                        'streetType' => null,
                        'suburb' => null,
                        'postcode' => null,
                        'state' => null,
                        'countryCode' => CountryCodeType::Australia->value,
                        'type' => AddressType::Previous->value,
                    ],
                ],
            ]));
    }
};
