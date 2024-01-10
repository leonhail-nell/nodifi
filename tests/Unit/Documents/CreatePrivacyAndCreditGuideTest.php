<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Box\Box;
use App\Box\DataTransferObjects\File;
use App\Box\DataTransferObjects\SignRequest;
use App\Box\Requests\UploadFile;
use App\Documents\Actions\CreditGuideAndQuote as ActionsCreditGuideAndQuote;
use App\Documents\Actions\PrivacyForApplicant;
use App\Documents\CreditGuideAndQuote;
use App\Documents\DataTransferObjects\ACL;
use App\Documents\DataTransferObjects\Applicant;
use App\Documents\DataTransferObjects\CreditRepresentitive;
use App\Documents\DataTransferObjects\IDR;
use App\Documents\DataTransferObjects\Lender;
use App\Documents\DataTransferObjects\Top6;
use App\Documents\Documents;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Documents\Jobs\CreatePrivacyAndCreditGuide;
use App\Documents\PrivacyDisclosure as DocumentsPrivacyDisclosure;
use App\Models\Application\Application;
use App\Models\Application\PrivacyDisclosure;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Mockery\MockInterface;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

/**
 * @group DocumentGeneration
 * @group DocumentGeneration-CreditGuide
 * @group DocumentGeneration-PrivacyDisclosure
 */
class CreatePrivacyAndCreditGuideTest extends TenantedTestCase
{
    use MocksSnowflakes;
    use WithFaker;

    protected ?DocumentsPrivacyDisclosure $privacyDisclosure = null;

    protected ?CreditGuideAndQuote $creditGuideAndQuote = null;

    protected ?Documents $documentsService = null;

    public function setUp(): void
    {
        $this->travelTo('2017-06-15');

        parent::setUp();

        Storage::fake();

        $top6 = new Top6(
            new Lender('Lender 1'),
            new Lender('Lender 2'),
            new Lender('Lender 3'),
            new Lender('Lender 4'),
            new Lender('Lender 5'),
            new Lender('Lender 6'),
        );

        $cr = new CreditRepresentitive(
            name: 'Sam Greenwood',
            entityName: 'Sam\'s Loans',
            address: '1/262 Marion Road Netley SA 5037',
            phone: '0400000000',
            abn: '12345678900',
            top6: $top6,
            number: '123456'
        );

        $acl = new ACL(
            number: '123456',
            entityName: 'ACL Holder',
            address: '1 King William St Adelaide SA 5000',
            email: 'acl@holder.com.au',
            abn: '98765432100',
            phone: '0400000000',
            top6: $top6
        );

        $applicant = new Applicant(
            name: 'Elliot Bloem',
            email: 'elliot@nodifi.com.au',
            phone: '0400000000'
        );

        $idr = new IDR(
            address: '123 Fake At, Adelaide, SA 5000',
            email: 'complaints@idr.com.au',
            phone: '0400000000'
        );

        $application = Application::factory()->consumerIndividual()->create();

        $this->creditGuideAndQuote = new CreditGuideAndQuote($cr, $acl, $applicant, $idr);
        $this->privacyDisclosure = new DocumentsPrivacyDisclosure(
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

    /** @test */
    public function it_generates_a_privacy_pdf_document_from_object(): void
    {
        $this->documentsService
            ->generatePdf($this->privacyDisclosure)
            ->save('test.pdf');

        Storage::assertExists('test.pdf');
    }

    /** @test */
    public function it_generates_a_combined_privacy_and_credit_guide_from_templates_and_updates_the_applicant_for_assister()
    {
        $this->freezeTime();

        /** @var Application $application */
        $application = Application::factory()->consumerIndividual()->targetAssister()->create();

        $privacyDisclosure = $application->primaryApplicant()->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->current()->make()
        );

        $primaryApplicant = $application->primaryApplicant()->refresh();

        $signRequest = new SignRequest(
            id: $this->faker->uuid,
            url: $this->faker->url,
            status: 'successful'
        );

        $this->mock(Box::class, function (MockInterface $mock) use ($application, $primaryApplicant, $signRequest, $privacyDisclosure) {
            $mock->shouldReceive('uploadFromContent')->once()->withSomeOfArgs("Privacy-{$application->id}-{$primaryApplicant->id}-{$privacyDisclosure->id}.pdf")->once()->andReturn(new File(['id' => 'privacy-file-id', 'name' => "Privacy-{$application->id}->{$primaryApplicant->id}-{$privacyDisclosure->id}.pdf"]));
            $mock->shouldReceive('uploadFromContent')->once()->withSomeOfArgs("CreditGuideAndQuote-{$application->id}-{$primaryApplicant->id}-{$privacyDisclosure->id}.docx")->once()->andReturn(new File(['id' => 'pccg-file-id', 'name' => "CreditGuideAndQuote-{$application->id}-{$primaryApplicant->id}-{$privacyDisclosure->id}.docx"]));
            $mock->shouldReceive('createSignRequest')->once()->withSomeOfArgs($application->primaryApplicant()->privacyDisclosure->email, ['privacy-file-id', 'pccg-file-id'])->andReturn($signRequest);
        });

        CreatePrivacyAndCreditGuide::dispatchSync($application->primaryApplicant());

        tap($privacyDisclosure->fresh(), function (PrivacyDisclosure $privacyDisclosure) use ($signRequest) {
            $this->assertEquals($signRequest->id, $privacyDisclosure->document_id);
            $this->assertEquals($signRequest->url, $privacyDisclosure->url);

            $this->assertSame($privacyDisclosure->sent_at->toDateTimeString(), Date::now()->toDateTimeString());
            $this->assertNull($privacyDisclosure->signed_at);
            $this->assertFalse($privacyDisclosure->isSigned());
        });

        $this->assertFileDoesNotExist(base_path("Privacy-{$application->id}-{$primaryApplicant->id}-{$privacyDisclosure->id}.pdf"));
        $this->assertFileDoesNotExist(base_path("CreditGuideAndQuote-{$application->id}-{$primaryApplicant->id}-{$privacyDisclosure->id}.docx"));
    }

    /** @test */
    public function it_will_error_if_there_is_no_privacy_disclosure()
    {
        $this->expectException(DocumentGenerationFailed::class);

        CreatePrivacyAndCreditGuide::dispatch(
            Application::factory()->consumerIndividual()->targetAssister()->create()->primaryApplicant(),
        );
    }

    /** @test */
    public function it_will_error_if_there_is_no_current_privacy_disclosure()
    {
        $this->expectException(DocumentGenerationFailed::class);

        /** @var \App\Models\Application\Application */
        $application = Application::factory()->consumerIndividual()->targetAssister()->create();

        $application->primaryApplicant()->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->expired()->make()
        );

        CreatePrivacyAndCreditGuide::dispatch($application->primaryApplicant());
    }

    /** @test */
    public function it_will_error_if_privacy_disclosure_is_unable_to_upload()
    {
        $this->expectException(DocumentGenerationFailed::class);

        Saloon::fake([
            UploadFile::class => MockResponse::fixture('box-response-error'),
        ]);

        /** @var Application $application */
        $application = Application::factory()->consumerIndividual()->targetAssister()->create();

        $application->primaryApplicant()->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->current()->make()
        );

        CreatePrivacyAndCreditGuide::dispatch($application->primaryApplicant());
    }
}
