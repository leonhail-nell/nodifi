<?php

namespace Tests\Unit\Documents;

use App\Data\Groups\GroupSettingsData;
use App\Documents\CreditGuideAndQuote;
use App\Documents\CreditProposalDisclosureDocument;
use App\Documents\DataTransferObjects\Aggregator;
use App\Documents\DataTransferObjects\Applicant;
use App\Documents\DataTransferObjects\Broker;
use App\Documents\DataTransferObjects\Lender;
use App\Documents\DataTransferObjects\Loan;
use App\Documents\DataTransferObjects\Referrer;
use App\Documents\DataTransferObjects\Top6;
use App\Documents\PrivacyDisclosure;
use Ramsey\Uuid\Uuid;
use RuntimeException;
use SplFileInfo;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

/**
 * @group DocumentGeneration
 */
class DocumentGenerationTest extends TestCase
{
    /**
     * @test
     *
     * @group DocumentGeneration-PrivacyDisclosure
     */
    public function it_generates_a_privacy_document()
    {
        $privacy = new PrivacyDisclosure(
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
            applicant: new Applicant(
                name: 'Sam Greenwood',
                phone: '0423350768',
                email: 'sam@samgreenwood.me'
            )
        );

        $filename = Uuid::uuid4().'.docx';
        $privacy->generate($filename);

        $this->assertInstanceOf(SplFileInfo::class, $privacy->file());
        $this->assertFileExists($privacy->file()->getRealPath());
        $this->assertIsString($privacy->contents());

        $this->assertFileExists($filename);
    }

    /** @test */
    public function it_handles_file_not_yet_generated()
    {
        $privacy = new PrivacyDisclosure(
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
            applicant: new Applicant(
                name: 'Sam Greenwood',
                phone: '0423350768',
                email: 'sam@samgreenwood.me'
            )
        );

        $this->expectException(RuntimeException::class);

        $privacy->file();
    }

    /**
     * @test
     *
     * @group DocumentGeneration-CreditGuide
     */
    public function it_generates_a_credit_guide_and_quote()
    {
        $creditGuideAndQuote = new CreditGuideAndQuote(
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
            applicant: new Applicant(
                name: 'Sam Greenwood',
                phone: '0423350768',
                email: 'sam@samgreenwood.me'
            ),
            top6: new Top6(
                lender1: new Lender('ANZ'),
                lender2: new Lender('CBA'),
                lender3: new Lender('Westpac'),
                lender4: new Lender('Pepper'),
                lender5: new Lender('Plenti'),
                lender6: new Lender('Money3'),
            )
        );

        $filename = Uuid::uuid4().'.docx';
        $creditGuideAndQuote->generate($filename);

        $this->assertInstanceOf(SplFileInfo::class, $creditGuideAndQuote->file());
        $this->assertFileExists($creditGuideAndQuote->file()->getRealPath());
        $this->assertIsString($creditGuideAndQuote->contents());

        $this->assertFileExists($filename);
    }

    /** @test */
    public function it_generates_a_credit_proposal_disclosure_document()
    {
        $creditProposalDisclosureDocument = new CreditProposalDisclosureDocument(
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

        $filename = Uuid::uuid4().'.docx';
        $creditProposalDisclosureDocument->generate($filename);

        $this->assertInstanceOf(SplFileInfo::class, $creditProposalDisclosureDocument->file());
        $this->assertFileExists($creditProposalDisclosureDocument->file()->getRealPath());
        $this->assertIsString($creditProposalDisclosureDocument->contents());

        $this->assertFileExists($filename);
    }

    /**
     * @test
     *
     * @dataProvider top6LendersProvider
     */
    public function it_throws_exception_if_top_6_lenders_are_not_set(array $lenders)
    {
        $this->expectException(HttpException::class);

        Top6::fromSettings(GroupSettingsData::fromArray([
            'lenders' => $lenders,
        ]));
    }

    public function top6LendersProvider(): array
    {
        return [
            'Empty set' => [[]],
            'Not enough' => [['First', 'Second', 'Third']],
            'Too many' => [['First', 'Second', 'Third', 'Fourth', 'Fifth', 'Sixth', 'Sevent']],
        ];
    }
}
