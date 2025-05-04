<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Box\Box;
use App\Box\DataTransferObjects\File;
use App\Box\DataTransferObjects\SignRequest;
use App\Box\Requests\CreateSignRequest;
use App\Box\Requests\UploadFile;
use App\Documents\Actions\CreditGuideAndQuote as ActionsCreditGuideAndQuote;
use App\Documents\Actions\PrivacyForApplicant;
use App\Documents\CreditGuideAndQuote;
use App\Documents\Documents;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Documents\Jobs\CreatePrivacyAndCreditGuide;
use App\Documents\PrivacyDisclosure as DocumentsPrivacyDisclosure;
use App\Documents\SalesforceCreditGuideAndQuote;
use App\Models\Application\Application;
use App\Models\Application\Group as ApplicationGroup;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Storage;
use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

#[Group('DocumentGeneration')]
#[Group('DocumentGeneration-CreditGuide')]
#[Group('DocumentGeneration-PrivacyDisclosure')]
class CreatePrivacyAndCreditGuideTest extends TenantedTestCase
{
    use MocksSnowflakes;
    use WithFaker;

    protected ?DocumentsPrivacyDisclosure $privacyDisclosure = null;

    protected ?CreditGuideAndQuote $creditGuideAndQuote = null;

    protected ?Documents $documentsService = null;

    protected function setUp(): void
    {
        $this->travelTo('2017-06-15');

        parent::setUp();

        Storage::fake();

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

        $application = Application::factory()->consumerIndividual()->owned()->create();

        $this->creditGuideAndQuote = new SalesforceCreditGuideAndQuote(
            $application,
            $application->primaryApplicant(),
            $relationship,
            $partner
        );

        $this->privacyDisclosure = DocumentsPrivacyDisclosure::forApplicationApplicant(
            $application,
            $application->primaryApplicant(),
            'ACL Holder',
            '98765432100',
            '1 King William St Adelaide SA 5000',
            '0400000000',
        );

        $this->documentsService = app(Documents::class);

        $this->mock(ActionsCreditGuideAndQuote::class)->shouldReceive('__invoke')->andReturn($this->creditGuideAndQuote);
        $this->mock(PrivacyForApplicant::class)->shouldReceive('__invoke')->andReturn($this->privacyDisclosure);
    }

    #[Test]
    public function it_generates_a_privacy_pdf_document_from_object(): void
    {
        $this->documentsService
            ->generatePdf($this->privacyDisclosure)
            ->save('test.pdf');

        Storage::assertExists('test.pdf');
    }

    #[Test]
    public function it_generates_a_credit_guide_pdf_document_from_object(): void
    {
        $this->documentsService
            ->generatePdf($this->creditGuideAndQuote)
            ->save('test.pdf');

        Storage::assertExists('test.pdf');
    }

    #[Test]
    public function it_generates_a_combined_privacy_and_credit_guide_from_templates_and_updates_the_applicant_for_assister(): void
    {
        $this->freezeTime();

        /** @var Application $application */
        $application = Application::factory()->consumerIndividual()->targetAssister()->owned()->create();

        $privacyDisclosure = $application->primaryApplicant()->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->current()->make()
        );

        $primaryApplicant = $application->primaryApplicant()->refresh();

        $signRequest = new SignRequest(
            id: $this->faker->uuid(),
            url: $this->faker->url(),
            status: 'successful'
        );

        $this->mock(Box::class, function (MockInterface $mock) use ($application, $primaryApplicant, $signRequest, $privacyDisclosure) {
            $mock->shouldReceive('uploadFromContent')->once()->withSomeOfArgs(
                ($privacyFilename = vsprintf('Privacy-%s-%s-%s-%s.pdf', [
                    $primaryApplicant->name(),
                    $application->id,
                    $primaryApplicant->id,
                    $privacyDisclosure->id,
                ])),
            )->once()->andReturn(new File(['id' => 'privacy-file-id', 'name' => $privacyFilename]));
            $mock->shouldReceive('uploadFromContent')->once()->withSomeOfArgs(
                ($creditGuideQuoteFilename = vsprintf('CreditGuideAndQuote-%s-%s-%s-%s.pdf', [
                    $primaryApplicant->name(),
                    $application->id,
                    $primaryApplicant->id,
                    $privacyDisclosure->id,
                ]))
            )->once()->andReturn(new File(['id' => 'pccg-file-id', 'name' => $creditGuideQuoteFilename]));
            $mock->shouldReceive('createSignRequest')->once()->withSomeOfArgs($application->primaryApplicant()->privacyDisclosure->email, ['privacy-file-id', 'pccg-file-id'])->andReturn($signRequest);
        });

        CreatePrivacyAndCreditGuide::dispatchSync($application->primaryApplicant());

        tap($privacyDisclosure->fresh(), function (PrivacyDisclosure $privacyDisclosure) use ($signRequest) {
            $this->assertEquals($signRequest->id, $privacyDisclosure->document_id);
            $this->assertEquals($signRequest->url, $privacyDisclosure->url);

            $this->assertNull($privacyDisclosure->signed_at);
            $this->assertFalse($privacyDisclosure->isSigned());
        });

        $this->assertFileDoesNotExist(base_path("Privacy-{$application->id}-{$primaryApplicant->id}-{$privacyDisclosure->id}.pdf"));
        $this->assertFileDoesNotExist(base_path("CreditGuideAndQuote-{$application->id}-{$primaryApplicant->id}-{$privacyDisclosure->id}.pdf"));
    }

    #[Test]
    public function it_will_error_if_there_is_no_privacy_disclosure(): void
    {
        $this->expectException(DocumentGenerationFailed::class);

        CreatePrivacyAndCreditGuide::dispatch(
            Application::factory()->consumerIndividual()->targetAssister()->owned()->create()->primaryApplicant(),
        );
    }

    #[Test]
    public function it_will_error_if_there_is_no_current_privacy_disclosure(): void
    {
        $this->expectException(DocumentGenerationFailed::class);

        /** @var \App\Models\Application\Application */
        $application = Application::factory()->consumerIndividual()->targetAssister()->owned()->create();

        $application->primaryApplicant()->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->expired()->make()
        );

        CreatePrivacyAndCreditGuide::dispatch($application->primaryApplicant());
    }

    #[Test]
    public function it_will_error_if_privacy_disclosure_is_unable_to_upload(): void
    {
        $this->expectException(DocumentGenerationFailed::class);

        Saloon::fake([
            UploadFile::class => MockResponse::fixture('box-response-error'),
        ]);

        /** @var Application $application */
        $application = Application::factory()->consumerIndividual()->owned()->targetAssister()->create();

        $application->primaryApplicant()->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->current()->make()
        );

        CreatePrivacyAndCreditGuide::dispatch($application->primaryApplicant());
    }

    #[Test]
    public function it_handles_error_when_sign_request_creation_failed(): void
    {
        $this->expectException(DocumentGenerationFailed::class);

        Saloon::fake([
            CreateSignRequest::class => MockResponse::fixture('box-create-sign-request-response-error'),
        ]);

        /** @var Application $application */
        $application = Application::factory()->consumerIndividual()->targetAssister()->create();

        $application->primaryApplicant()->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->current()->make()
        );

        CreatePrivacyAndCreditGuide::dispatch($application->primaryApplicant());
    }

    #[Test]
    public function it_generates_privacy_template_only_for_commercial_application(): void
    {
        $this->freezeTime();

        $application = Application::factory()->targetAssister()->owned()->create();
        $application->loan()->save(
            Loan::factory()->commercialEntity()->make()
        );

        $person = $application->people()->save(
            Person::factory()->make()
        );

        $privacyDisclosure = $person->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->current()->make()
        );

        $signRequest = new SignRequest(
            id: $this->faker->uuid(),
            url: $this->faker->url(),
            status: 'successful'
        );

        $this->mock(Box::class, function (MockInterface $mock) use ($application, $person, $signRequest, $privacyDisclosure) {
            $mock->shouldReceive('uploadFromContent')->once()->withSomeOfArgs(
                vsprintf('Privacy-%s-%s-%s-%s.pdf', [
                    $person->name(),
                    $application->id,
                    $person->id,
                    $privacyDisclosure->id,
                ])
            )->once()->andReturn(new File(['id' => 'privacy-file-id', 'name' => "Privacy-{$application->id}->{$person->id}-{$privacyDisclosure->id}.pdf"]));
            $mock->shouldNotReceive('uploadFromContent')->withSomeOfArgs(
                vsprintf('CreditGuideAndQuote-%s-%s-%s-%s.pdf', [
                    $person->name(),
                    $application->id,
                    $person->id,
                    $privacyDisclosure->id,
                ])
            );

            $mock->shouldReceive('createSignRequest')->once()->withSomeOfArgs($person->privacyDisclosure->email, ['privacy-file-id'])->andReturn($signRequest);
        });

        CreatePrivacyAndCreditGuide::dispatch($person);

        tap($privacyDisclosure->fresh(), function (PrivacyDisclosure $privacyDisclosure) use ($signRequest) {
            $this->assertEquals($signRequest->id, $privacyDisclosure->document_id);
            $this->assertEquals($signRequest->url, $privacyDisclosure->url);

            $this->assertNull($privacyDisclosure->signed_at);
            $this->assertFalse($privacyDisclosure->isSigned());
        });
    }

    #[Test]
    public function it_uses_the_broker_groups_lender_list_on_the_privacy_consent(): void
    {
        $application = Application::factory()->owned()->create();

        $application->loan()->save(
            Loan::factory()->commercialEntity()->make()
        );

        $person = $application->people()->save(
            Person::factory()->make()
        );

        $lender1 = Lender::factory()->create();
        $lender2 = Lender::factory()->create();
        $application->group->lenders()->sync([$lender1->id => ['show_on_privacy' => true], $lender2->id => ['show_on_privacy' => false]]);

        $document = new \App\Documents\PrivacyDisclosure(
            $person->fullname(),
            'Entity Name',
            'ABN',
            'Address',
            'Phone',
            $application->group->lendersForPrivacy,
        );

        expect($document->data()['lenders'])->toHaveCount(1)
            ->and($document->data()['lenders'][0])->id->toBe($lender1->id);
    }

    #[Test]
    public function it_returns_full_name_of_applicant(): void
    {
        $application = Application::factory()->owned()->create();

        $application->loan()->save(
            Loan::factory()->commercialEntity()->make()
        );

        $person = $application->people()->save(
            Person::factory()->make([
                'first_name' => 'Allison',
                'middle_name' => 'Hermiston',
                'last_name' => 'Hirthe',
            ])
        );

        $document = new \App\Documents\PrivacyDisclosure(
            $person->fullname(),
            'Entity Name',
            'ABN',
            'Address',
            'Phone',
            collect()
        );

        expect($document->data()['customerName'])->toBe('Allison Hermiston Hirthe');
    }

    #[Test]
    public function it_sets_default_fields(): void
    {
        $this->travelTo('2025-04-30');

        $group = ApplicationGroup::factory()->create();

        $document = \App\Documents\PrivacyDisclosure::forExternalCollaborator(
            partner: $group,
            applicantName: 'Test Person',
            dateSigned: null,
            signature: null,
            currentDate: null,
        );

        expect($document->data())
            ->{'dateSigned'}->toBe('[[d|1]]')
            ->{'signature'}->toBe('[[s|1]]')
            ->{'currentDate'}->toBe('30-04-2025');
    }

    #[Test]
    public function it_sets_default_fields_when_passed_empty_strings(): void
    {
        $this->travelTo('2025-04-30');

        $group = ApplicationGroup::factory()->create();

        $document = \App\Documents\PrivacyDisclosure::forExternalCollaborator(
            partner: $group,
            applicantName: 'Test Person',
            dateSigned: '',
            signature: '',
            currentDate: '',
        );

        expect($document->data())
            ->{'dateSigned'}->toBe('[[d|1]]')
            ->{'signature'}->toBe('[[s|1]]')
            ->{'currentDate'}->toBe('30-04-2025');
    }

    #[Test]
    public function it_uses_fields_when_specified(): void
    {
        $group = ApplicationGroup::factory()->create();

        $document = \App\Documents\PrivacyDisclosure::forExternalCollaborator(
            partner: $group,
            applicantName: 'Test Person',
            dateSigned: 'APPLICANT_SIGNED',
            signature: 'APPLICANT_SIGNATURE',
            currentDate: '2025-05-01',
        );

        expect($document->data())
            ->{'dateSigned'}->toBe('APPLICANT_SIGNED')
            ->{'signature'}->toBe('APPLICANT_SIGNATURE')
            ->{'currentDate'}->toBe('2025-05-01');
    }
}
