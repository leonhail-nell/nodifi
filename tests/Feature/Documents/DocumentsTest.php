<?php

declare(strict_types=1);

namespace Tests\Feature\Documents;

use App\Documents\CreditGuideAndQuote;
use App\Documents\DataTransferObjects\ACL;
use App\Documents\DataTransferObjects\Applicant;
use App\Documents\DataTransferObjects\CreditRepresentitive;
use App\Documents\DataTransferObjects\IDR;
use App\Documents\DataTransferObjects\Lender;
use App\Documents\DataTransferObjects\Top6;
use App\Documents\Documents;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Documents\TaxInvoiceRequest;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Storage;
use Tests\TenantedTestCase;

/**
 * @group Slow
 */
class DocumentsTest extends TenantedTestCase
{
    private Documents $documents;

    public function setUp(): void
    {
        parent::setUp();

        Storage::fake();

        $this->documents = $this->app->make(Documents::class);
    }

    /**
     * @test
     */
    public function it_generates_a_document_and_returns_content(): void
    {
        $application = Application::factory()->create();
        $document = new TaxInvoiceRequest($application);

        $this->assertNotEmpty($this->documents->generatePdf($document)->content());
    }

    /**
     * @test
     */
    public function it_generates_a_document_and_returns_download_response(): void
    {
        $application = Application::factory()->create();
        $document = new TaxInvoiceRequest($application);

        /** @var \Illuminate\Http\Response */
        $response = $this->documents->generatePdf($document)->download();

        $this->assertEquals($this->documents->content(), $response->content());
        $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
        $this->assertEquals('attachment; filename="Tax Invoice Request for Application.pdf"', $response->headers->get('Content-Disposition'));
    }

    /**
     * @test
     */
    public function it_generates_a_docx_document_and_returns_download_response(): void
    {
        $document = new CreditGuideAndQuote(
            broker: new CreditRepresentitive(
                name: 'Sams Loans',
                abn: '11 222 333 444',
                address: 'Level 1, 262 Marion Road, Netley SA 5037',
                phone: '1300 123 456',
                entityName: 'Viancs Entityname',
                top6: new Top6(
                    lender1: new Lender('ANZ'),
                    lender2: new Lender('CBA'),
                    lender3: new Lender('Westpac'),
                    lender4: new Lender('Pepper'),
                    lender5: new Lender('Plenti'),
                    lender6: new Lender('Money3'),
                ),
                number: '555 666 777'
            ),
            acl: new ACL(
                number: '12345678',
                entityName: 'Viancs Company',
                address: 'Level 1, 262 Marion Road, Netley SA 5037',
                email: 'partner@contact.com.au',
                phone: '1300 123 456',
                abn: '11 222 333 444',
                top6: new Top6(
                    lender1: new Lender('ANZ'),
                    lender2: new Lender('CBA'),
                    lender3: new Lender('Westpac'),
                    lender4: new Lender('Pepper'),
                    lender5: new Lender('Plenti'),
                    lender6: new Lender('Money3'),
                ),
            ),
            applicant: new Applicant(
                name: 'Sam Greenwood',
                phone: '0423350768',
                email: 'sam@samgreenwood.me'
            ),
            idr: new IDR(
                address: 'Vianca Aquino',
                phone: '0484371494',
                email: 'vianca@aquino.me'
            )
        );

        /** @var \Illuminate\Http\Response */
        $response = $this->documents->generateDocx($document)->download();

        $this->assertEquals($this->documents->content(), $response->content());
        $this->assertEquals('application/docx', $response->headers->get('Content-Type'));
        $this->assertEquals('attachment; filename="CreditGuideAndQuote.docx"', $response->headers->get('Content-Disposition'));
    }

    /**
     * @test
     */
    public function it_generates_a_document_and_returns_inline_response(): void
    {
        $application = Application::factory()->create();
        $document = new TaxInvoiceRequest($application);

        /** @var \Illuminate\Http\Response */
        $response = $this->documents->generatePdf($document)->inline();

        $this->assertEquals($this->documents->content(), $response->content());
        $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
        $this->assertEquals('inline; filename="Tax Invoice Request for Application.pdf"', $response->headers->get('Content-Disposition'));
    }

    /**
     * @test
     */
    public function it_generates_a_docx_document_and_returns_inline_response(): void
    {
        $document = new CreditGuideAndQuote(
            broker: new CreditRepresentitive(
                name: 'Sams Loans',
                abn: '11 222 333 444',
                address: 'Level 1, 262 Marion Road, Netley SA 5037',
                phone: '1300 123 456',
                entityName: 'Viancs Entityname',
                top6: new Top6(
                    lender1: new Lender('ANZ'),
                    lender2: new Lender('CBA'),
                    lender3: new Lender('Westpac'),
                    lender4: new Lender('Pepper'),
                    lender5: new Lender('Plenti'),
                    lender6: new Lender('Money3'),
                ),
                number: '555 666 777'
            ),
            acl: new ACL(
                number: '12345678',
                entityName: 'Viancs Company',
                address: 'Level 1, 262 Marion Road, Netley SA 5037',
                email: 'partner@contact.com.au',
                phone: '1300 123 456',
                abn: '11 222 333 444',
                top6: new Top6(
                    lender1: new Lender('ANZ'),
                    lender2: new Lender('CBA'),
                    lender3: new Lender('Westpac'),
                    lender4: new Lender('Pepper'),
                    lender5: new Lender('Plenti'),
                    lender6: new Lender('Money3'),
                ),
            ),
            applicant: new Applicant(
                name: 'Sam Greenwood',
                phone: '0423350768',
                email: 'sam@samgreenwood.me'
            ),
            idr: new IDR(
                address: 'Vianca Aquino',
                phone: '0484371494',
                email: 'vianca@aquino.me'
            )
        );

        /** @var \Illuminate\Http\Response */
        $response = $this->documents->generateDocx($document)->inline();

        $this->assertEquals($this->documents->content(), $response->content());
        $this->assertEquals('application/docx', $response->headers->get('Content-Type'));
        $this->assertEquals('inline; filename="CreditGuideAndQuote.docx"', $response->headers->get('Content-Disposition'));
    }
    /**
     * @test
     */
    public function it_generates_a_document_and_saves(): void
    {
        $application = Application::factory()->create();
        $document = new TaxInvoiceRequest($application);

        $path = $this->documents->generatePdf($document)->save('my-special-report.pdf');

        $this->assertEquals($this->documents->content(), Storage::get($path));
        $this->assertEquals('my-special-report.pdf', $path);
        Storage::assertExists('my-special-report.pdf');
    }

    /**
     * @test
     */
    public function it_fails_when_the_generation_step_is_skipped(): void
    {
        $this->expectException(DocumentGenerationFailed::class);
        $this->expectExceptionCode(DocumentGenerationFailed::NO_DOCUMENT_GENERATED);

        $this->documents->download();
    }
}
