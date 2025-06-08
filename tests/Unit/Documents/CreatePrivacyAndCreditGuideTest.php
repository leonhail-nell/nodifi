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
use App\Documents\MyCRMCreditGuideAndQuote;
use App\Documents\PrivacyDisclosure as DocumentsPrivacyDisclosure;
use App\Models\Application\Application;
use App\Models\Application\Group as ApplicationGroup;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use App\MyCRM\Data\Brokers\BrokerInfoData;
use App\MyCRM\Data\Brokers\BrokerLicenseData;
use App\MyCRM\Data\Brokers\LicenseeInfoData;
use App\MyCRM\Data\Brokers\TopLenderData;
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

        $application = Application::factory()->consumerIndividual()->owned()->create();

        $application->owner->defaultGroup->settings->lenders->topSix = ['Pepper', 'CBA', 'NAB', 'ANZ', 'ING', 'Bluestone'];
        $application->owner->defaultGroup->save();
        $application->group->refresh();

        $this->creditGuideAndQuote = new MyCRMCreditGuideAndQuote(
            applicantName: 'ACL Holder',
            creditRep: $application->group->refresh(),
            loanWriter: $application->owner,
            creditLicense: new BrokerLicenseData(
                creditLicenseNumber: '',
                name: '',
                companyNumber: '',
                businessNumber: '',
                email: '',
                phone: '',
                address: '',
                idrComplaintsOfficer: '',
                idrAddress: '',
                idrEmail: '',
                idrPhone: '',
                creditRepresentativeNumber : '',
                isBrokerCreditRepresentative: true
            ),
            topLenders: new TopLenderData(
                brokerInfo: new BrokerInfoData(
                    topLenderList: ['Pepper', 'CBA', 'NAB', 'ANZ', 'ING', 'Bluestone'],
                    lastYearLenderCount: 6,
                    brokerFullName: 'Bobs Jones'
                ), licenseeInfo: new LicenseeInfoData(
                    topLenderList: ['Pepper', 'CBA', 'NAB', 'ANZ', 'ING', 'Bluestone'],
                )
            )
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

    #[Test]
    public function it_generates_privacy_template_only_for_nbs_applicant(): void
    {
        $this->freezeTime();

        /** @var Application $application */
        $application = Application::factory()->consumerNonBorrowingSpouse()->targetAssister()->owned()->create();

        $nbsApplicant = $application->people->filter->isNonBorrower()->first();

        $privacyDisclosure = $nbsApplicant->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->current()->make()
        );

        $nbsApplicant = $nbsApplicant->refresh();

        $signRequest = new SignRequest(
            id: $this->faker->uuid(),
            url: $this->faker->url(),
            status: 'successful'
        );

        $this->mock(Box::class, function (MockInterface $mock) use ($application, $nbsApplicant, $signRequest, $privacyDisclosure) {
            $mock->shouldReceive('uploadFromContent')->once()->withSomeOfArgs(
                ($privacyFilename = vsprintf('Privacy-%s-%s-%s-%s.pdf', [
                    $nbsApplicant->name(),
                    $application->id,
                    $nbsApplicant->id,
                    $privacyDisclosure->id,
                ])),
            )->once()->andReturn(new File(['id' => 'privacy-file-id', 'name' => $privacyFilename]));
            $mock->shouldNotReceive('uploadFromContent')->withSomeOfArgs(
                vsprintf('CreditGuideAndQuote-%s-%s-%s-%s.pdf', [
                    $nbsApplicant->name(),
                    $application->id,
                    $nbsApplicant->id,
                    $privacyDisclosure->id,
                ])
            );

            $mock->shouldReceive('createSignRequest')->once()->withSomeOfArgs($nbsApplicant->privacyDisclosure->email, ['privacy-file-id'])->andReturn($signRequest);
        });

        CreatePrivacyAndCreditGuide::dispatch($nbsApplicant);

        tap($privacyDisclosure->fresh(), function (PrivacyDisclosure $privacyDisclosure) use ($signRequest) {
            $this->assertEquals($signRequest->id, $privacyDisclosure->document_id);
            $this->assertEquals($signRequest->url, $privacyDisclosure->url);

            $this->assertNull($privacyDisclosure->signed_at);
            $this->assertFalse($privacyDisclosure->isSigned());
        });
    }
}
