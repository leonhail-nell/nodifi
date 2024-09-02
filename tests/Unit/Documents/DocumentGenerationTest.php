<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Documents\CreditGuideAndQuote;
use App\Documents\Documents;
use App\Documents\SalesforceCreditGuideAndQuote;
use App\Documents\SalesforceCreditProposalDisclosureDocument;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\CreditProposalDisclosure;
use App\Models\Application\Lender;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;
use Illuminate\Support\Facades\Storage;
use Ramsey\Uuid\Uuid;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Slow', 'DocumentGeneration');

it('generates a credit guide and quote', function () {
    Storage::fake();

    $creditGuideAndQuote = createCreditGuideAndQuote();

    $documents = app()->make(Documents::class);

    $filename = Uuid::uuid4().'.pdf';
    $documents->generatePdf($creditGuideAndQuote)->save($filename);
    $contents = $documents->content();

    Storage::assertExists($filename);
    $this->assertIsString($contents);
    $this->assertFileExists(Storage::path($filename));
})->group('DocumentGeneration-CreditGuide');

it('generates a credit proposal disclosure document', function () {
    Storage::fake();

    $creditProposalDisclosureDocument = createCpdd();

    $documents = $this->app->make(Documents::class);

    $documents->generatePdf($creditProposalDisclosureDocument)->save('test.pdf');
    $contents = $documents->content();

    Storage::assertExists('test.pdf');
    $this->assertIsString($contents);
    $this->assertFileExists(Storage::path('test.pdf'));
});

function createCreditGuideAndQuote(): CreditGuideAndQuote
{
    $relationship = Relationship::make([
        'Id' => 'asdfqwerty',
        'Partner__c' => 'asdfqwerty',
        'Associated_Account__c' => 'asdfqwerty',
        'Nodifi_Username__c' => '',
        'Contact_Name__c' => 'Bob Lictest',
        'Contact_Email__c' => 'elliot.bloem+lictest@nodifi.com.au',
        'Contact_Email1__c' => 'elliot.bloem+lictest@nodifi.com.au',
        'Contact_Mobile1__c' => '0412345678',
        'ACR_Number__c' => '112233',
        'Credit_Rep_or_Employee__c' => 'Authorised Credit Rep',
        'Contractor_ABN__c' => '112233442211',
        'rel_creditrep_lender1__c' => '1',
        'rel_creditrep_lender2__c' => '2',
        'rel_creditrep_lender3__c' => '3',
        'rel_creditrep_lender4__c' => '4',
        'rel_creditrep_lender5__c' => '5',
        'rel_creditrep_lender6__c' => '6',
        'CreatedDate' => '2023-10-17T02:36:33.000000Z',
        'LastModifiedDate' => '2023-10-20T03:14:57.000000Z',
        'IsDeleted' => false,
    ]);

    $partner = Partner::make([
        'Id' => 'asdfqwerty',
        'Name' => 'Bobs Asset Finance',
        'Legal_Entity_Name__c' => 'asdfqwerty',
        'Legal_Entity_Name_Text__c' => 'Bobs Finance House Pty Ltd',
        'Partner_ABN1__c' => '22233445566',
        'Full_Address__c' => '123 Main Street, ADELAIDE SA 5000 Australia',
        'Partner_Phone__c' => '0400000000',
        'Authorised_Officer_Email__c' => 'john@doe.com',
        'Registered_Business_Name__c' => 'Bobs Asset Finance',
        'Credit_Authority_Type__c' => 'Australian Credit Licence',
        'Credit_Authority_Number__c' => '22334455',
        'IDR_Contact_Email__c' => 'thisisidr@nodifi.com.au',
        'IDR_Contact_Phone__c' => '0881234567',
        'IDR_Full_Address__c' => '262 Marion Road, Netley, South Australia, 5037',
        'Licensee__c' => 'a489p0000006G5JAAU',
        'Licensee_ACL__c' => '43214321',
        'CR_Licensee_Lender_1__c' => 'Pepper',
        'CR_Licensee_Lender_2__c' => 'CBA',
        'CR_Licensee_Lender_3__c' => 'NAB',
        'CR_Licensee_Lender_4__c' => 'ANZ',
        'CR_Licensee_Lender_5__c' => 'ING',
        'CR_Licensee_Lender_6__c' => 'Bluestone',
        'CR_Licensee_IDR_Phone__c' => '0400000000',
        'CR_Licensee_IDR_Email__c' => 'licenseeidr@nodifi.com.au',
        'Partner_Email__c' => null,
        'InvTo_Address_L1__c' => '123 Main Street',
        'InvTo_Address_L2__c' => 'ADELAIDE SA 5000',
        'Top_6_Lender_1__c' => 'Pepper',
        'Top_6_Lender_2__c' => 'CBA',
        'Top_6_Lender_3__c' => 'NAB',
        'Top_6_Lender_4__c' => 'ANZ',
        'Top_6_Lender_5__c' => 'ING',
        'Top_6_Lender_6__c' => 'Bluestone',
        'Licensee_Top_6_1__c' => 'Pepper',
        'Licensee_Top_6_2__c' => 'CBA',
        'Licensee_Top_6_3__c' => 'NAB',
        'Licensee_Top_6_4__c' => 'ANZ',
        'Licensee_Top_6_5__c' => 'ING',
        'Licensee_Top_6_6__c' => 'Bluestone',
        'Licensee_Name__c' => 'Bobs Asset Finance',
        'Licensee_ABN__c' => '22233445566',
        'CreatedDate' => '2023-10-16T22:20:57.000000Z',
        'LastModifiedDate' => '2023-10-17T01:32:58.000000Z',
        'IsDeleted' => false,
    ]);

    $application = Application::factory()->consumerIndividual()->create();

    return new SalesforceCreditGuideAndQuote(
        $application,
        $application->primaryApplicant(),
        $relationship,
        $partner
    );
}

function createCpdd()
{
    $relationship = Relationship::make([
        'Id' => 'asdfqwerty',
        'Partner__c' => 'asdfqwerty',
        'Associated_Account__c' => 'asdfqwerty',
        'Nodifi_Username__c' => '',
        'Contact_Name__c' => 'Bob Lictest',
        'Contact_Email__c' => 'elliot.bloem+lictest@nodifi.com.au',
        'Contact_Email1__c' => 'elliot.bloem+lictest@nodifi.com.au',
        'Contact_Mobile1__c' => '0412345678',
        'ACR_Number__c' => '112233',
        'Credit_Rep_or_Employee__c' => 'Authorised Credit Rep',
        'Contractor_ABN__c' => '112233442211',
        'rel_creditrep_lender1__c' => '1',
        'rel_creditrep_lender2__c' => '2',
        'rel_creditrep_lender3__c' => '3',
        'rel_creditrep_lender4__c' => '4',
        'rel_creditrep_lender5__c' => '5',
        'rel_creditrep_lender6__c' => '6',
        'CreatedDate' => '2023-10-17T02:36:33.000000Z',
        'LastModifiedDate' => '2023-10-20T03:14:57.000000Z',
        'IsDeleted' => false,
    ]);

    $partner = Partner::make([
        'Id' => 'asdfqwerty',
        'Name' => 'Bobs Asset Finance',
        'Legal_Entity_Name__c' => 'asdfqwerty',
        'Legal_Entity_Name_Text__c' => 'Bobs Finance House Pty Ltd',
        'Partner_ABN1__c' => '22233445566',
        'Full_Address__c' => '123 Main Street, ADELAIDE SA 5000 Australia',
        'Partner_Phone__c' => '0400000000',
        'Authorised_Officer_Email__c' => 'john@doe.com',
        'Registered_Business_Name__c' => 'Bobs Asset Finance',
        'Credit_Authority_Type__c' => 'Australian Credit Licence',
        'Credit_Authority_Number__c' => '22334455',
        'IDR_Contact_Email__c' => 'thisisidr@nodifi.com.au',
        'IDR_Contact_Phone__c' => '0881234567',
        'IDR_Full_Address__c' => '262 Marion Road, Netley, South Australia, 5037',
        'Licensee__c' => 'a489p0000006G5JAAU',
        'Licensee_ACL__c' => '43214321',
        'CR_Licensee_Lender_1__c' => 'Pepper',
        'CR_Licensee_Lender_2__c' => 'CBA',
        'CR_Licensee_Lender_3__c' => 'NAB',
        'CR_Licensee_Lender_4__c' => 'ANZ',
        'CR_Licensee_Lender_5__c' => 'ING',
        'CR_Licensee_Lender_6__c' => 'Bluestone',
        'CR_Licensee_IDR_Phone__c' => '0400000000',
        'CR_Licensee_IDR_Email__c' => 'licenseeidr@nodifi.com.au',
        'Partner_Email__c' => null,
        'InvTo_Address_L1__c' => '123 Main Street',
        'InvTo_Address_L2__c' => 'ADELAIDE SA 5000',
        'Top_6_Lender_1__c' => 'Pepper',
        'Top_6_Lender_2__c' => 'CBA',
        'Top_6_Lender_3__c' => 'NAB',
        'Top_6_Lender_4__c' => 'ANZ',
        'Top_6_Lender_5__c' => 'ING',
        'Top_6_Lender_6__c' => 'Bluestone',
        'Licensee_Top_6_1__c' => 'Pepper',
        'Licensee_Top_6_2__c' => 'CBA',
        'Licensee_Top_6_3__c' => 'NAB',
        'Licensee_Top_6_4__c' => 'ANZ',
        'Licensee_Top_6_5__c' => 'ING',
        'Licensee_Top_6_6__c' => 'Bluestone',
        'Licensee_Name__c' => 'Bobs Asset Finance',
        'Licensee_ABN__c' => '22233445566',
        'CreatedDate' => '2023-10-16T22:20:57.000000Z',
        'LastModifiedDate' => '2023-10-17T01:32:58.000000Z',
        'IsDeleted' => false,
    ]);

    $application = Application::factory()->consumerIndividual()->create();

    $application->creditProposalDisclosures()->save(
        CreditProposalDisclosure::factory()->current()->create(),
    );

    $application->loan->actualLender()->associate(
        Lender::where('slug', LenderSlug::Westpac->value)->first()
    );

    return new SalesforceCreditProposalDisclosureDocument(
        applicant: $application->primaryApplicant(),
        application: $application,
        relationship: $relationship,
        partner: $partner,
    );
}
