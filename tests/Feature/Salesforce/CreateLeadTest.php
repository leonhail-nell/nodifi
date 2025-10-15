<?php

declare(strict_types=1);

use App\Salesforce\Actions\CreateLeadAction;
use App\Salesforce\Data\LeadData;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\SObjects\CreateRecord;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\SalesforceFixture;
use Tests\TestCase;

uses(TestCase::class)->group('Salesforce');

describe(CreateLeadAction::class, function () {
    it('can create a lead', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/lead/auth'),
            CreateRecord::class => MockResponse::fixture('salesforce/lead/create_success'),
        ]);

        $attributes = [
            'FirstName' => 'Jane',
            'LastName' => 'Smith',
            'Email' => 'jane.smith@example.com',
            'Company' => 'Test Company',
            'Status' => 'New',
        ];

        $lead = app(CreateLeadAction::class)->__invoke($attributes);

        expect($lead)
            ->toBeInstanceOf(LeadData::class)
            ->id->toBe('00Q9200000AvOPgAAN')
            ->firstName->toBe('Jane')
            ->lastName->toBe('Smith')
            ->email->toBe('jane.smith@example.com')
            ->company->toBe('Test Company')
            ->status->toBe('New');
    });
});
