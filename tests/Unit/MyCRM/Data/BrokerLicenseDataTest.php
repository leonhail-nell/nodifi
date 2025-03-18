<?php

declare(strict_types=1);

use App\MyCRM\Data\Brokers\BrokerLicenseData;
use Tests\TestCase;

uses(TestCase::class)->group('MyCRM');

beforeEach(function () {
    $this->creditLicense = new BrokerLicenseData(
        creditLicenseNumber: '475676',
        name: 'Entourage Finance Pty Ltd',
        companyNumber: '605295234',
        businessNumber: '63605295234',
        email: 'damien@entourage.com.au',
        phone: '394211651',
        address: 'Level 5, 9-11 Cremorne St, Cremorne VIC 3121',
        idrComplaintsOfficer: 'LM Broker Services Complaints',
        idrAddress: 'GPO Box 5200, Sydney NSW 2001',
        idrEmail: 'resolutions@loanmarketgroup.com',
        idrPhone: '1800 763 486 (free call)',
        creditRepresentativeNumber: '',
        isBrokerCreditRepresentative: false,
        orgCreditRepresentativeNumber: '',
        isOrgCreditRepresentative: false,
    );
});

describe(BrokerLicenseData::class, function () {
    it('formats a credit authority line for an employee of a credit licensee', function () {
        expect($this->creditLicense->formatLicenseeDetails())->toBe('Australian Credit License Number: 475676');
    });

    it('formats a credit authority line for an employee who explicitly has a credit rep number', function () {
        $this->creditLicense->isBrokerCreditRepresentative = true;
        $this->creditLicense->creditRepresentativeNumber = '559031';

        expect($this->creditLicense->formatCreditRepDetails())->toBe('Credit Representative Number: 559031');
    });
});
