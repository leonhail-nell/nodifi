<?php

declare(strict_types=1);

namespace Tests\Feature\Documents\Generators;

use App\Documents\CreditProposalDisclosureDocument;
use App\Documents\DataTransferObjects\ACL;
use App\Documents\DataTransferObjects\Applicant;
use App\Documents\DataTransferObjects\CPDD;
use App\Documents\DataTransferObjects\CreditRepresentitive;
use App\Documents\DataTransferObjects\Lender;
use App\Documents\DataTransferObjects\Loan;
use App\Documents\DataTransferObjects\Referrer;
use App\Documents\DataTransferObjects\Top6;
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
            coApplicant: new Applicant(
                name: 'Vianca Aquino',
                phone: '0423350768',
                email: 'vianca@aquino.me'
            ),
            lender: new Lender('ANZ'),
            loan: new Loan(
                amountFinanced: 10000,
                establishmentFee: 500,
                riskFee: 100,
                ppsrFee: 100,
                totalComission: 250,
                term: 60,
                balloonAmount: 12000,
                originationFee: 990,
                requestedBalloon: 12000,
                requestedTerm: 60,
                requestedPaymentFrequency: 'Monthly',
                saleType: 'Dealer',
                budgetedPaymentAmount: 20000
            ),
            referrer: new Referrer("Elliot's Loans", 50),
            cpdd: new CPDD(
                clientLenderPreference: 'I prefer this lender',
                whyThisLender: 'I choose this lender because it has low interest',
                lookingFor: 'looking for this lender',
                priorities: 'Loan Flexibility, Fast Settlement, Lowest Repayments, Low Early Payout Fees, Maximum Pre-
                Approval Limit',
                needsObjectives: 'This is needs an objective',
                clientBudgetedMonthlyRepayment: 'Monthly',
                clientAdditionalPayments: 'This is additional payment',
                clientSettlement: 'This is settlement',
                otherPriorities: 'I have other priorities',
                recommendationReasoning: 'This is recommendation reasoning'
            )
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
