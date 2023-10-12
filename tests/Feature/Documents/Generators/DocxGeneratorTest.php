<?php

declare(strict_types=1);

namespace Tests\Feature\Documents\Generators;

use App\Documents\CreditProposalDisclosureDocument;
use App\Documents\DataTransferObjects\Aggregator;
use App\Documents\DataTransferObjects\Applicant;
use App\Documents\DataTransferObjects\Broker;
use App\Documents\DataTransferObjects\Lender;
use App\Documents\DataTransferObjects\Loan;
use App\Documents\DataTransferObjects\Referrer;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Documents\Generators\DocxGenerator;
use SplFileInfo;
use Tests\TenantedTestCase;

class DocxGeneratorTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_generates_a_docx(): void
    {
        $generator = new DocxGenerator();

        $document = new CreditProposalDisclosureDocument(
            broker: new Broker(
                name: 'Sams Loans',
                abn: '11 222 333 444',
                address: 'Level 1, 262 Marion Road, Netley SA 5037',
                aggregator: new Aggregator(
                    name: 'Nodifi Pty Ltd',
                    acl: '518444',
                    abn: '19 619 419 028',
                ),
                email: 'contact@brokerdomain.com.au',
                phone: '1300 123 456',
                privacy: 'https://samgreenwood.me/document.pdf',
                trust: 'Greenwood Family Trust',
                tradingName: 'The Best Loans',
                crn: '123 456 789',
                acn: '555 666 777',
            ),
            applicants: [new Applicant(
                name: 'Sam Greenwood',
                phone: '0423350768',
                email: 'sam@samgreenwood.me'
            )],
            lender: new Lender('ANZ'),
            loan: new Loan(
                amountFinanced: 10000,
                establishmentFee: 500,
                riskFee: 100,
                ppsrFee: 100,
                totalComission: 250,
                term: 60,
                originationFee: 990
            ),
            referrer: new Referrer("Elliot's Loans", 50)
        );

        $base64 = $generator->generate($document);

        $this->assertNotEmpty($base64);
    }

    /**
     * @test
     */
    public function it_fails_if_the_document_doesnt_generate(): void
    {
        $generator = new DocxGenerator();

        $this->expectException(DocumentGenerationFailed::class);
        $this->expectExceptionCode(DocumentGenerationFailed::FILE_CANT_BE_CREATED);

        $generator->generate(new BadDocument);
    }
}

class BadDocument extends CreditProposalDisclosureDocument
{
    public function __construct()
    {
    }

    public function generate(?string $filename = null): ?SplFileInfo
    {
        return null;
    }
}
