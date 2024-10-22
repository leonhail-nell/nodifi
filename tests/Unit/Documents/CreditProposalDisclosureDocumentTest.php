<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Documents\SalesforceCreditProposalDisclosureDocument;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\CreditProposalDisclosure;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    Date::setTestNow('2024-01-10');
});

it('maps when partner is licensee and user is employee', function () {
    $relationship = Relationship::make([
        'Id' => 'asdf',
        'Partner__c' => 'asdf',
        'Associated_Account__c' => 'asdf',
        'Nodifi_Username__c' => 'PLAN.070543',
        'Contact_Name__c' => '',
        'Contact_Email__c' => '',
        'Contact_Email1__c' => '',
        'Contact_Mobile1__c' => '',
        'ACR_Number__c' => '656565',
        'Credit_Rep_or_Employee__c' => 'Employee',
        'Contractor_ABN__c' => '8877665599',
        'rel_creditrep_lender1__c' => 'ANZ',
        'rel_creditrep_lender2__c' => 'NAB',
        'rel_creditrep_lender3__c' => 'CBA',
        'rel_creditrep_lender4__c' => 'ING',
        'rel_creditrep_lender5__c' => 'Pepper',
        'rel_creditrep_lender6__c' => 'Liberty',
        'CreatedDate' => '2023-10-17T03:30:41.000000Z',
        'LastModifiedDate' => '2024-01-10T03:26:58.000000Z',
        'IsDeleted' => false,
    ]);

    $partner = Partner::make([
        'Id' => 'asdf',
        'Name' => "Jane's Finance Pty Ltd",
        'Legal_Entity_Name__c' => 'asdf',
        'Legal_Entity_Name_Text__c' => 'Janes Finance Pty Ltd',
        'Partner_ABN1__c' => '9988778899',
        'Full_Address__c' => '123 Fake Street, ADELAIDE SA 5000 Australia',
        'Partner_Phone__c' => '0400000000',
        'Authorised_Officer_Email__c' => null,
        'Registered_Business_Name__c' => 'Janes Finance',
        'Credit_Authority_Type__c' => 'Australian Credit Licence',
        'Credit_Authority_Number__c' => '321321',
        'IDR_Contact_Email__c' => 'jane.finance@nodifi.com.au',
        'IDR_Contact_Phone__c' => '1300123123',
        'IDR_Full_Address__c' => '321 Fake Street, Netley, South Australia 5037',
        'Licensee__c' => 'asdf',
        'Licensee_ACL__c' => '390222',
        'CR_Licensee_Lender_1__c' => null,
        'CR_Licensee_Lender_2__c' => null,
        'CR_Licensee_Lender_3__c' => null,
        'CR_Licensee_Lender_4__c' => null,
        'CR_Licensee_Lender_5__c' => null,
        'CR_Licensee_Lender_6__c' => null,
        'CR_Licensee_IDR_Phone__c' => null,
        'CR_Licensee_IDR_Email__c' => null,
        'Partner_Email__c' => null,
        'InvTo_Address_L1__c' => '123 Fake Street',
        'InvTo_Address_L2__c' => 'ADELAIDE SA 5000',
        'Top_6_Lender_1__c' => 'CBA',
        'Top_6_Lender_2__c' => 'NAB',
        'Top_6_Lender_3__c' => 'Firstmac',
        'Top_6_Lender_4__c' => 'Finance 1',
        'Top_6_Lender_5__c' => 'Pepper',
        'Top_6_Lender_6__c' => 'ING',
        'Licensee_Top_6_1__c' => '',
        'Licensee_Top_6_2__c' => '',
        'Licensee_Top_6_3__c' => null,
        'Licensee_Top_6_4__c' => null,
        'Licensee_Top_6_5__c' => '',
        'Licensee_Top_6_6__c' => '',
        'Licensee_Name__c' => '',
        'Licensee_ABN__c' => null,
        'CreatedDate' => '2023-10-17T02:39:24.000000Z',
        'LastModifiedDate' => '2024-01-10T05:00:13.000000Z',
        'IsDeleted' => false,
    ]);

    $application = createValidApplication();

    expect((new SalesforceCreditProposalDisclosureDocument(
        applicant: $application->primaryApplicant(),
        application: $application,
        relationship: $relationship,
        partner: $partner
    ))->data())->toMatchSnapshot();
});

it('maps when partner is licensee and user is credit rep', function () {
    $relationship = Relationship::make([
        'Id' => 'asdf',
        'Partner__c' => 'asdf',
        'Associated_Account__c' => 'asdf',
        'Nodifi_Username__c' => 'PLAN.070543',
        'Contact_Name__c' => 'Haydn',
        'Contact_Email__c' => 'haydn@nodifi.com.au',
        'Contact_Email1__c' => 'haydn@nodifi.com.au',
        'Contact_Mobile1__c' => '0400000000',
        'ACR_Number__c' => '656565',
        'Credit_Rep_or_Employee__c' => 'Authorised Credit Rep',
        'Contractor_ABN__c' => '8877665599',
        'rel_creditrep_lender1__c' => 'ANZ',
        'rel_creditrep_lender2__c' => 'NAB',
        'rel_creditrep_lender3__c' => 'CBA',
        'rel_creditrep_lender4__c' => 'ING',
        'rel_creditrep_lender5__c' => 'Pepper',
        'rel_creditrep_lender6__c' => 'Liberty',
        'CreatedDate' => '2023-10-17T03:30:41.000000Z',
        'LastModifiedDate' => '2024-01-10T03:26:58.000000Z',
        'IsDeleted' => false,
    ]);

    $partner = Partner::make([
        'Id' => 'asdf',
        'Name' => "Jane's Finance Pty Ltd",
        'Legal_Entity_Name__c' => 'asdf',
        'Legal_Entity_Name_Text__c' => 'Janes Finance Pty Ltd',
        'Partner_ABN1__c' => '9988778899',
        'Full_Address__c' => '123 Fake Street, ADELAIDE SA 5000 Australia',
        'Partner_Phone__c' => '0400000000',
        'Authorised_Officer_Email__c' => null,
        'Registered_Business_Name__c' => 'Janes Finance',
        'Credit_Authority_Type__c' => 'Australian Credit Licence',
        'Credit_Authority_Number__c' => '321321',
        'IDR_Contact_Email__c' => 'jane.finance@nodifi.com.au',
        'IDR_Contact_Phone__c' => '1300123123',
        'IDR_Full_Address__c' => '321 Fake Street, Netley, South Australia 5037',
        'Licensee__c' => 'asdf',
        'Licensee_ACL__c' => '390222',
        'CR_Licensee_Lender_1__c' => null,
        'CR_Licensee_Lender_2__c' => null,
        'CR_Licensee_Lender_3__c' => null,
        'CR_Licensee_Lender_4__c' => null,
        'CR_Licensee_Lender_5__c' => null,
        'CR_Licensee_Lender_6__c' => null,
        'CR_Licensee_IDR_Phone__c' => null,
        'CR_Licensee_IDR_Email__c' => null,
        'Partner_Email__c' => null,
        'InvTo_Address_L1__c' => '123 Fake Street',
        'InvTo_Address_L2__c' => 'ADELAIDE SA 5000',
        'Top_6_Lender_1__c' => 'CBA',
        'Top_6_Lender_2__c' => 'NAB',
        'Top_6_Lender_3__c' => 'Firstmac',
        'Top_6_Lender_4__c' => 'Finance 1',
        'Top_6_Lender_5__c' => 'Pepper',
        'Top_6_Lender_6__c' => 'ING',
        'Licensee_Top_6_1__c' => '',
        'Licensee_Top_6_2__c' => '',
        'Licensee_Top_6_3__c' => null,
        'Licensee_Top_6_4__c' => null,
        'Licensee_Top_6_5__c' => '',
        'Licensee_Top_6_6__c' => '',
        'Licensee_Name__c' => '',
        'Licensee_ABN__c' => null,
        'CreatedDate' => '2023-10-17T02:39:24.000000Z',
        'LastModifiedDate' => '2024-01-10T05:00:13.000000Z',
        'IsDeleted' => false,
    ]);

    $application = createValidApplication();

    expect((new SalesforceCreditProposalDisclosureDocument(
        applicant: $application->primaryApplicant(),
        application: $application,
        relationship: $relationship,
        partner: $partner
    ))->data())->toMatchSnapshot();
});

it('maps when partner is credit rep and user is employee', function () {
    $relationship = Relationship::make([
        'Id' => 'asdf',
        'Partner__c' => 'asdf',
        'Associated_Account__c' => 'asdf',
        'Nodifi_Username__c' => 'PLAN.070543',
        'Contact_Name__c' => null,
        'Contact_Email__c' => null,
        'Contact_Email1__c' => null,
        'Contact_Mobile1__c' => null,
        'ACR_Number__c' => '656565',
        'Credit_Rep_or_Employee__c' => 'Employee',
        'Contractor_ABN__c' => '8877665599',
        'rel_creditrep_lender1__c' => 'ANZ',
        'rel_creditrep_lender2__c' => 'NAB',
        'rel_creditrep_lender3__c' => 'CBA',
        'rel_creditrep_lender4__c' => 'ING',
        'rel_creditrep_lender5__c' => 'Pepper',
        'rel_creditrep_lender6__c' => 'Liberty',
        'CreatedDate' => '2023-10-17T03:30:41.000000Z',
        'LastModifiedDate' => '2024-01-10T03:26:58.000000Z',
        'IsDeleted' => false,
    ]);

    $partner = Partner::make([
        'Id' => 'asdf',
        'Name' => "Jane's Finance Pty Ltd",
        'Legal_Entity_Name__c' => 'asdf',
        'Legal_Entity_Name_Text__c' => 'Jane\'s Finance',
        'Partner_ABN1__c' => '',
        'Full_Address__c' => '123 Fake Street, ADELAIDE SA 5000 Australia',
        'Partner_Phone__c' => null,
        'Authorised_Officer_Email__c' => null,
        'Registered_Business_Name__c' => 'Janes Finance',
        'Credit_Authority_Type__c' => 'Authorised Credit Representative',
        'Credit_Authority_Number__c' => '1234',
        'IDR_Contact_Email__c' => 'jane.finance@nodifi.com.au',
        'IDR_Contact_Phone__c' => '1300123123',
        'IDR_Full_Address__c' => '321 Fake Street, Netley, South Australia 5037',
        'Licensee__c' => 'asdf',
        'Licensee_ACL__c' => '390222',
        'Licensee_Full_Address__c' => '123 Fake Street ADELAIDE 5000',
        'CR_Licensee_Lender_1__c' => null,
        'CR_Licensee_Lender_2__c' => null,
        'CR_Licensee_Lender_3__c' => null,
        'CR_Licensee_Lender_4__c' => null,
        'CR_Licensee_Lender_5__c' => null,
        'CR_Licensee_Lender_6__c' => null,
        'CR_Licensee_IDR_Phone__c' => '0400000000',
        'CR_Licensee_IDR_Email__c' => 'examle_idr@nodifi.com.au',
        'Partner_Email__c' => null,
        'InvTo_Address_L1__c' => null,
        'InvTo_Address_L2__c' => null,
        'Top_6_Lender_1__c' => 'CBA',
        'Top_6_Lender_2__c' => 'NAB',
        'Top_6_Lender_3__c' => 'Firstmac',
        'Top_6_Lender_4__c' => 'Finance 1',
        'Top_6_Lender_5__c' => 'Pepper',
        'Top_6_Lender_6__c' => 'ING',
        'Licensee_Top_6_1__c' => 'ING',
        'Licensee_Top_6_2__c' => 'Pepper',
        'Licensee_Top_6_3__c' => 'Finance 1',
        'Licensee_Top_6_4__c' => 'Firstmac',
        'Licensee_Top_6_5__c' => 'NAB',
        'Licensee_Top_6_6__c' => 'CBA',
        'Licensee_Name__c' => 'Loan Market Pty Ltd',
        'Licensee_ABN__c' => '89105230019',
        'CreatedDate' => '2023-10-17T02:39:24.000000Z',
        'LastModifiedDate' => '2024-01-10T05:00:13.000000Z',
        'IsDeleted' => false,
    ]);

    $application = createValidApplication();

    expect((new SalesforceCreditProposalDisclosureDocument(
        applicant: $application->primaryApplicant(),
        application: $application,
        relationship: $relationship,
        partner: $partner
    ))->data())->toMatchSnapshot();
});

it('maps when partner is credit rep and user is credit rep', function () {
    $relationship = Relationship::make([
        'Id' => 'asdf',
        'Partner__c' => 'asdf',
        'Associated_Account__c' => 'asdf',
        'Nodifi_Username__c' => 'PLAN.070543',
        'Contact_Name__c' => 'Jane Reptest',
        'Contact_Email__c' => 'test@nodifi.com.au',
        'Contact_Email1__c' => 'test@nodifi.com.au',
        'Contact_Mobile1__c' => '0400000000',
        'ACR_Number__c' => '656565',
        'Credit_Rep_or_Employee__c' => 'Authorised Credit Rep',
        'Contractor_ABN__c' => '8877665599',
        'rel_creditrep_lender1__c' => 'ANZ',
        'rel_creditrep_lender2__c' => 'NAB',
        'rel_creditrep_lender3__c' => 'CBA',
        'rel_creditrep_lender4__c' => 'ING',
        'rel_creditrep_lender5__c' => 'Pepper',
        'rel_creditrep_lender6__c' => 'Liberty',
        'CreatedDate' => '2023-10-17T03:30:41.000000Z',
        'LastModifiedDate' => '2024-01-10T03:26:58.000000Z',
        'IsDeleted' => false,
    ]);

    $partner = Partner::make([
        'Id' => 'asdf',
        'Name' => "Jane's Finance Pty Ltd",
        'Legal_Entity_Name__c' => 'asdf',
        'Legal_Entity_Name_Text__c' => 'Janes Finance Pty Ltd',
        'Partner_ABN1__c' => '9988778899',
        'Full_Address__c' => '123 Fake Street, ADELAIDE SA 5000 Australia',
        'Partner_Phone__c' => '0400000000',
        'Authorised_Officer_Email__c' => null,
        'Registered_Business_Name__c' => 'Janes Finance',
        'Credit_Authority_Type__c' => 'Authorised Credit Representative',
        'Credit_Authority_Number__c' => '321321',
        'IDR_Contact_Email__c' => null,
        'IDR_Contact_Phone__c' => null,
        'IDR_Full_Address__c' => '321 Fake Street, Netley, South Australia 5037',
        'Licensee__c' => 'asdf',
        'Licensee_ACL__c' => '390222',
        'Licensee_Full_Address__c' => '123 Fake Street ADELAIDE 5000',
        'CR_Licensee_Lender_1__c' => null,
        'CR_Licensee_Lender_2__c' => null,
        'CR_Licensee_Lender_3__c' => null,
        'CR_Licensee_Lender_4__c' => null,
        'CR_Licensee_Lender_5__c' => null,
        'CR_Licensee_Lender_6__c' => null,
        'CR_Licensee_IDR_Phone__c' => '0400000000',
        'CR_Licensee_IDR_Email__c' => 'examle_idr@nodifi.com.au',
        'Partner_Email__c' => null,
        'InvTo_Address_L1__c' => '123 Fake Street',
        'InvTo_Address_L2__c' => 'ADELAIDE SA 5000',
        'Top_6_Lender_1__c' => 'CBA',
        'Top_6_Lender_2__c' => 'NAB',
        'Top_6_Lender_3__c' => 'Firstmac',
        'Top_6_Lender_4__c' => 'Finance 1',
        'Top_6_Lender_5__c' => 'Pepper',
        'Top_6_Lender_6__c' => 'ING',
        'Licensee_Top_6_1__c' => 'ING',
        'Licensee_Top_6_2__c' => 'Pepper',
        'Licensee_Top_6_3__c' => 'Finance 1',
        'Licensee_Top_6_4__c' => 'Firstmac',
        'Licensee_Top_6_5__c' => 'NAB',
        'Licensee_Top_6_6__c' => 'CBA',
        'Licensee_Name__c' => 'Loan Market Pty Ltd',
        'Licensee_ABN__c' => '89105230019',
        'CreatedDate' => '2023-10-17T02:39:24.000000Z',
        'LastModifiedDate' => '2024-01-10T05:00:13.000000Z',
        'IsDeleted' => false,
    ]);

    $application = createValidApplication();

    expect((new SalesforceCreditProposalDisclosureDocument(
        applicant: $application->primaryApplicant(),
        application: $application,
        relationship: $relationship,
        partner: $partner
    ))->data())->toMatchSnapshot();
});

it('throws when theres no loan', function () {
    $relationship = Relationship::make([
        'Id' => 'asdf',
        'Partner__c' => 'asdf',
        'Associated_Account__c' => 'asdf',
        'Nodifi_Username__c' => 'PLAN.070543',
        'Contact_Name__c' => '',
        'Contact_Email__c' => '',
        'Contact_Email1__c' => '',
        'Contact_Mobile1__c' => '',
        'ACR_Number__c' => '656565',
        'Credit_Rep_or_Employee__c' => 'Employee',
        'Contractor_ABN__c' => '8877665599',
        'rel_creditrep_lender1__c' => 'ANZ',
        'rel_creditrep_lender2__c' => 'NAB',
        'rel_creditrep_lender3__c' => 'CBA',
        'rel_creditrep_lender4__c' => 'ING',
        'rel_creditrep_lender5__c' => 'Pepper',
        'rel_creditrep_lender6__c' => 'Liberty',
        'CreatedDate' => '2023-10-17T03:30:41.000000Z',
        'LastModifiedDate' => '2024-01-10T03:26:58.000000Z',
        'IsDeleted' => false,
    ]);

    $partner = Partner::make([
        'Id' => 'asdf',
        'Name' => "Jane's Finance Pty Ltd",
        'Legal_Entity_Name__c' => 'asdf',
        'Legal_Entity_Name_Text__c' => 'Janes Finance Pty Ltd',
        'Partner_ABN1__c' => '9988778899',
        'Full_Address__c' => '123 Fake Street, ADELAIDE SA 5000 Australia',
        'Partner_Phone__c' => '0400000000',
        'Authorised_Officer_Email__c' => null,
        'Registered_Business_Name__c' => 'Janes Finance',
        'Credit_Authority_Type__c' => 'Australian Credit Licence',
        'Credit_Authority_Number__c' => '321321',
        'IDR_Contact_Email__c' => 'jane.finance@nodifi.com.au',
        'IDR_Contact_Phone__c' => '1300123123',
        'IDR_Full_Address__c' => '321 Fake Street, Netley, South Australia 5037',
        'Licensee__c' => 'asdf',
        'Licensee_ACL__c' => '390222',
        'CR_Licensee_Lender_1__c' => null,
        'CR_Licensee_Lender_2__c' => null,
        'CR_Licensee_Lender_3__c' => null,
        'CR_Licensee_Lender_4__c' => null,
        'CR_Licensee_Lender_5__c' => null,
        'CR_Licensee_Lender_6__c' => null,
        'CR_Licensee_IDR_Phone__c' => null,
        'CR_Licensee_IDR_Email__c' => null,
        'Partner_Email__c' => null,
        'InvTo_Address_L1__c' => '123 Fake Street',
        'InvTo_Address_L2__c' => 'ADELAIDE SA 5000',
        'Top_6_Lender_1__c' => 'CBA',
        'Top_6_Lender_2__c' => 'NAB',
        'Top_6_Lender_3__c' => 'Firstmac',
        'Top_6_Lender_4__c' => 'Finance 1',
        'Top_6_Lender_5__c' => 'Pepper',
        'Top_6_Lender_6__c' => 'ING',
        'Licensee_Top_6_1__c' => '',
        'Licensee_Top_6_2__c' => '',
        'Licensee_Top_6_3__c' => null,
        'Licensee_Top_6_4__c' => null,
        'Licensee_Top_6_5__c' => '',
        'Licensee_Top_6_6__c' => '',
        'Licensee_Name__c' => '',
        'Licensee_ABN__c' => null,
        'CreatedDate' => '2023-10-17T02:39:24.000000Z',
        'LastModifiedDate' => '2024-01-10T05:00:13.000000Z',
        'IsDeleted' => false,
    ]);

    $application = createValidApplication();

    $application->loan->delete();

    new SalesforceCreditProposalDisclosureDocument(
        applicant: $application->refresh()->primaryApplicant(),
        application: $application,
        relationship: $relationship,
        partner: $partner
    );
})->throws(
    exception: DocumentGenerationFailed::class,
    exceptionCode: DocumentGenerationFailed::MISSING_DATA
);

it('throws when theres no lender', function () {
    $relationship = Relationship::make([
        'Id' => 'asdf',
        'Partner__c' => 'asdf',
        'Associated_Account__c' => 'asdf',
        'Nodifi_Username__c' => 'PLAN.070543',
        'Contact_Name__c' => '',
        'Contact_Email__c' => '',
        'Contact_Email1__c' => '',
        'Contact_Mobile1__c' => '',
        'ACR_Number__c' => '656565',
        'Credit_Rep_or_Employee__c' => 'Employee',
        'Contractor_ABN__c' => '8877665599',
        'rel_creditrep_lender1__c' => 'ANZ',
        'rel_creditrep_lender2__c' => 'NAB',
        'rel_creditrep_lender3__c' => 'CBA',
        'rel_creditrep_lender4__c' => 'ING',
        'rel_creditrep_lender5__c' => 'Pepper',
        'rel_creditrep_lender6__c' => 'Liberty',
        'CreatedDate' => '2023-10-17T03:30:41.000000Z',
        'LastModifiedDate' => '2024-01-10T03:26:58.000000Z',
        'IsDeleted' => false,
    ]);

    $partner = Partner::make([
        'Id' => 'asdf',
        'Name' => "Jane's Finance Pty Ltd",
        'Legal_Entity_Name__c' => 'asdf',
        'Legal_Entity_Name_Text__c' => 'Janes Finance Pty Ltd',
        'Partner_ABN1__c' => '9988778899',
        'Full_Address__c' => '123 Fake Street, ADELAIDE SA 5000 Australia',
        'Partner_Phone__c' => '0400000000',
        'Authorised_Officer_Email__c' => null,
        'Registered_Business_Name__c' => 'Janes Finance',
        'Credit_Authority_Type__c' => 'Australian Credit Licence',
        'Credit_Authority_Number__c' => '321321',
        'IDR_Contact_Email__c' => 'jane.finance@nodifi.com.au',
        'IDR_Contact_Phone__c' => '1300123123',
        'IDR_Full_Address__c' => '321 Fake Street, Netley, South Australia 5037',
        'Licensee__c' => 'asdf',
        'Licensee_ACL__c' => '390222',
        'CR_Licensee_Lender_1__c' => null,
        'CR_Licensee_Lender_2__c' => null,
        'CR_Licensee_Lender_3__c' => null,
        'CR_Licensee_Lender_4__c' => null,
        'CR_Licensee_Lender_5__c' => null,
        'CR_Licensee_Lender_6__c' => null,
        'CR_Licensee_IDR_Phone__c' => null,
        'CR_Licensee_IDR_Email__c' => null,
        'Partner_Email__c' => null,
        'InvTo_Address_L1__c' => '123 Fake Street',
        'InvTo_Address_L2__c' => 'ADELAIDE SA 5000',
        'Top_6_Lender_1__c' => 'CBA',
        'Top_6_Lender_2__c' => 'NAB',
        'Top_6_Lender_3__c' => 'Firstmac',
        'Top_6_Lender_4__c' => 'Finance 1',
        'Top_6_Lender_5__c' => 'Pepper',
        'Top_6_Lender_6__c' => 'ING',
        'Licensee_Top_6_1__c' => '',
        'Licensee_Top_6_2__c' => '',
        'Licensee_Top_6_3__c' => null,
        'Licensee_Top_6_4__c' => null,
        'Licensee_Top_6_5__c' => '',
        'Licensee_Top_6_6__c' => '',
        'Licensee_Name__c' => '',
        'Licensee_ABN__c' => null,
        'CreatedDate' => '2023-10-17T02:39:24.000000Z',
        'LastModifiedDate' => '2024-01-10T05:00:13.000000Z',
        'IsDeleted' => false,
    ]);

    $application = createValidApplication();

    $application->loan->actualLender()->dissociate();

    $application->creditProposalDisclosure->update([
        'lender_name' => null,
    ]);

    new SalesforceCreditProposalDisclosureDocument(
        applicant: $application->refresh()->primaryApplicant(),
        application: $application,
        relationship: $relationship,
        partner: $partner
    );
})->throws(
    exception: DocumentGenerationFailed::class,
    exceptionCode: DocumentGenerationFailed::MISSING_DATA
);

it('throws when theres no cpd', function () {
    $relationship = Relationship::make([
        'Id' => 'asdf',
        'Partner__c' => 'asdf',
        'Associated_Account__c' => 'asdf',
        'Nodifi_Username__c' => 'PLAN.070543',
        'Contact_Name__c' => '',
        'Contact_Email__c' => '',
        'Contact_Email1__c' => '',
        'Contact_Mobile1__c' => '',
        'ACR_Number__c' => '656565',
        'Credit_Rep_or_Employee__c' => 'Employee',
        'Contractor_ABN__c' => '8877665599',
        'rel_creditrep_lender1__c' => 'ANZ',
        'rel_creditrep_lender2__c' => 'NAB',
        'rel_creditrep_lender3__c' => 'CBA',
        'rel_creditrep_lender4__c' => 'ING',
        'rel_creditrep_lender5__c' => 'Pepper',
        'rel_creditrep_lender6__c' => 'Liberty',
        'CreatedDate' => '2023-10-17T03:30:41.000000Z',
        'LastModifiedDate' => '2024-01-10T03:26:58.000000Z',
        'IsDeleted' => false,
    ]);

    $partner = Partner::make([
        'Id' => 'asdf',
        'Name' => "Jane's Finance Pty Ltd",
        'Legal_Entity_Name__c' => 'asdf',
        'Legal_Entity_Name_Text__c' => 'Janes Finance Pty Ltd',
        'Partner_ABN1__c' => '9988778899',
        'Full_Address__c' => '123 Fake Street, ADELAIDE SA 5000 Australia',
        'Partner_Phone__c' => '0400000000',
        'Authorised_Officer_Email__c' => null,
        'Registered_Business_Name__c' => 'Janes Finance',
        'Credit_Authority_Type__c' => 'Australian Credit Licence',
        'Credit_Authority_Number__c' => '321321',
        'IDR_Contact_Email__c' => 'jane.finance@nodifi.com.au',
        'IDR_Contact_Phone__c' => '1300123123',
        'IDR_Full_Address__c' => '321 Fake Street, Netley, South Australia 5037',
        'Licensee__c' => 'asdf',
        'Licensee_ACL__c' => '390222',
        'CR_Licensee_Lender_1__c' => null,
        'CR_Licensee_Lender_2__c' => null,
        'CR_Licensee_Lender_3__c' => null,
        'CR_Licensee_Lender_4__c' => null,
        'CR_Licensee_Lender_5__c' => null,
        'CR_Licensee_Lender_6__c' => null,
        'CR_Licensee_IDR_Phone__c' => null,
        'CR_Licensee_IDR_Email__c' => null,
        'Partner_Email__c' => null,
        'InvTo_Address_L1__c' => '123 Fake Street',
        'InvTo_Address_L2__c' => 'ADELAIDE SA 5000',
        'Top_6_Lender_1__c' => 'CBA',
        'Top_6_Lender_2__c' => 'NAB',
        'Top_6_Lender_3__c' => 'Firstmac',
        'Top_6_Lender_4__c' => 'Finance 1',
        'Top_6_Lender_5__c' => 'Pepper',
        'Top_6_Lender_6__c' => 'ING',
        'Licensee_Top_6_1__c' => '',
        'Licensee_Top_6_2__c' => '',
        'Licensee_Top_6_3__c' => null,
        'Licensee_Top_6_4__c' => null,
        'Licensee_Top_6_5__c' => '',
        'Licensee_Top_6_6__c' => '',
        'Licensee_Name__c' => '',
        'Licensee_ABN__c' => null,
        'CreatedDate' => '2023-10-17T02:39:24.000000Z',
        'LastModifiedDate' => '2024-01-10T05:00:13.000000Z',
        'IsDeleted' => false,
    ]);

    $application = createValidApplication();

    $application->creditProposalDisclosure->delete();

    new SalesforceCreditProposalDisclosureDocument(
        applicant: $application->refresh()->primaryApplicant(),
        application: $application,
        relationship: $relationship,
        partner: $partner
    );
})->throws(
    exception: DocumentGenerationFailed::class,
    exceptionCode: DocumentGenerationFailed::MISSING_DATA
);

it('maps the financier when the selected lender is a custom lender', function () {
    $relationship = Relationship::make([
        'Id' => 'asdf',
        'Partner__c' => 'asdf',
        'Associated_Account__c' => 'asdf',
        'Nodifi_Username__c' => 'PLAN.070543',
        'Contact_Name__c' => '',
        'Contact_Email__c' => '',
        'Contact_Email1__c' => '',
        'Contact_Mobile1__c' => '',
        'ACR_Number__c' => '656565',
        'Credit_Rep_or_Employee__c' => 'Employee',
        'Contractor_ABN__c' => '8877665599',
        'rel_creditrep_lender1__c' => 'ANZ',
        'rel_creditrep_lender2__c' => 'NAB',
        'rel_creditrep_lender3__c' => 'CBA',
        'rel_creditrep_lender4__c' => 'ING',
        'rel_creditrep_lender5__c' => 'Pepper',
        'rel_creditrep_lender6__c' => 'Liberty',
        'CreatedDate' => '2023-10-17T03:30:41.000000Z',
        'LastModifiedDate' => '2024-01-10T03:26:58.000000Z',
        'IsDeleted' => false,
    ]);

    $partner = Partner::make([
        'Id' => 'asdf',
        'Name' => "Jane's Finance Pty Ltd",
        'Legal_Entity_Name__c' => 'asdf',
        'Legal_Entity_Name_Text__c' => 'Janes Finance Pty Ltd',
        'Partner_ABN1__c' => '9988778899',
        'Full_Address__c' => '123 Fake Street, ADELAIDE SA 5000 Australia',
        'Partner_Phone__c' => '0400000000',
        'Authorised_Officer_Email__c' => null,
        'Registered_Business_Name__c' => 'Janes Finance',
        'Credit_Authority_Type__c' => 'Australian Credit Licence',
        'Credit_Authority_Number__c' => '321321',
        'IDR_Contact_Email__c' => 'jane.finance@nodifi.com.au',
        'IDR_Contact_Phone__c' => '1300123123',
        'IDR_Full_Address__c' => '321 Fake Street, Netley, South Australia 5037',
        'Licensee__c' => 'asdf',
        'Licensee_ACL__c' => '390222',
        'CR_Licensee_Lender_1__c' => null,
        'CR_Licensee_Lender_2__c' => null,
        'CR_Licensee_Lender_3__c' => null,
        'CR_Licensee_Lender_4__c' => null,
        'CR_Licensee_Lender_5__c' => null,
        'CR_Licensee_Lender_6__c' => null,
        'CR_Licensee_IDR_Phone__c' => null,
        'CR_Licensee_IDR_Email__c' => null,
        'Partner_Email__c' => null,
        'InvTo_Address_L1__c' => '123 Fake Street',
        'InvTo_Address_L2__c' => 'ADELAIDE SA 5000',
        'Top_6_Lender_1__c' => 'CBA',
        'Top_6_Lender_2__c' => 'NAB',
        'Top_6_Lender_3__c' => 'Firstmac',
        'Top_6_Lender_4__c' => 'Finance 1',
        'Top_6_Lender_5__c' => 'Pepper',
        'Top_6_Lender_6__c' => 'ING',
        'Licensee_Top_6_1__c' => '',
        'Licensee_Top_6_2__c' => '',
        'Licensee_Top_6_3__c' => null,
        'Licensee_Top_6_4__c' => null,
        'Licensee_Top_6_5__c' => '',
        'Licensee_Top_6_6__c' => '',
        'Licensee_Name__c' => '',
        'Licensee_ABN__c' => null,
        'CreatedDate' => '2023-10-17T02:39:24.000000Z',
        'LastModifiedDate' => '2024-01-10T05:00:13.000000Z',
        'IsDeleted' => false,
    ]);

    $application = createValidApplication();

    $application->loan->actualLender()->dissociate();

    $application->creditProposalDisclosure->update([
        'lender_name' => 'mickey money',
    ]);

    expect(
        (new SalesforceCreditProposalDisclosureDocument(
            applicant: $application->primaryApplicant(),
            application: $application,
            relationship: $relationship,
            partner: $partner
        ))->data()
    )->financier->toBe('Mickey Money');
});

function createValidApplication(): Application
{
    return tap(Application::factory()->create(), function ($application) {
        $application->loan()->save(
            Loan::factory()->consumerIndividual()->create([
                'actual_required_loan_amount' => 20000.50,
                'actual_risk_fee' => 245.24,
                'risk_fee_financed' => false,
                'actual_ppsr_fee' => 123.45,
                'ppsr_fee_financed' => false,
                'actual_bank_fees' => 400.25,
                'bank_fees_financed' => false,
                'origination_fee_financed' => false,
                'actual_broker_fee' => 452.2,
                'actual_term_months' => 36,
                'actual_balloon' => 100,
                'actual_monthly_payments' => 191800.41,
            ])
        );

        $application->people()->saveMany([
            Person::factory()->applicant()->consumerIndividual()->primaryPerson()->create(),
            Person::factory()->applicant()->consumerIndividual()->secondaryPerson()->create(),
            Person::factory()->applicant()->create(),
        ]);

        $application->loan->actualLender()->associate(
            Lender::where('slug', LenderSlug::Westpac->value)->first()
        );

        $application->creditProposalDisclosures()->saveMany([
            CreditProposalDisclosure::factory()->current()->create(),
            CreditProposalDisclosure::factory()->void()->create(),
        ]);

        return $application;
    });
}
