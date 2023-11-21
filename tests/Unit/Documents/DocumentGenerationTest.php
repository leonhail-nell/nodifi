<?php

namespace Tests\Unit\Documents;

use App\Data\Groups\GroupSettingsData;
use App\Documents\CreditGuideAndQuote;
use App\Documents\CreditProposalDisclosureDocument;
use App\Documents\DataTransferObjects\ACL;
use App\Documents\DataTransferObjects\Applicant;
use App\Documents\DataTransferObjects\CPDD;
use App\Documents\DataTransferObjects\CreditRepresentitive;
use App\Documents\DataTransferObjects\IDR;
use App\Documents\DataTransferObjects\Lender;
use App\Documents\DataTransferObjects\Loan;
use App\Documents\DataTransferObjects\Referrer;
use App\Documents\DataTransferObjects\Top6;
use App\Documents\Documents;
use App\Documents\PrivacyDisclosure;
use App\Values\Abn;
use Illuminate\Support\Facades\Storage;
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
    private function privacy(): PrivacyDisclosure
    {
        return new PrivacyDisclosure(
            broker: new CreditRepresentitive(
                name: 'Sam Greenwood',
                entityName: 'Sam\'s Loans',
                address: 'Level 1 / 262 Marion Road, Netley, SA 5037',
                phone: '1300 000 000',
                abn: new Abn('83105221967'),
                top6: Top6::forAssister(),
                number: '112233',
            ),
            acl: new ACL(
                number: '445566',
                entityName: 'Big Dog ACL',
                address: 'Level 1 / 262 Marion Road, Netley, SA 5037',
                email: 'bigdog@lmg.broker',
                abn: new Abn('19619419028'),
                top6: Top6::forAssister(),
                phone: '0400000000',
            ),
            applicant: new Applicant(
                name: 'Sam Greenwood',
                phone: '0423350768',
                email: 'sam@samgreenwood.me'
            )
        );
    }

    private function creditGuideAndQuote(): CreditGuideAndQuote
    {
        return new CreditGuideAndQuote(
            broker: new CreditRepresentitive(
                name: 'Sam Greenwood',
                entityName: 'Sam\'s Loans',
                address: 'Level 1 / 262 Marion Road, Netley, SA 5037',
                phone: '1300 000 000',
                abn: new Abn('83105221967'),
                top6: Top6::forAssister(),
                number: '112233',
            ),
            acl: new ACL(
                number: '445566',
                entityName: 'Big Dog ACL',
                address: 'Level 1 / 262 Marion Road, Netley, SA 5037',
                email: 'bigdog@lmg.broker',
                abn: new Abn('19619419028'),
                top6: Top6::forAssister(),
                phone: '0400000000',
            ),
            applicant: new Applicant(
                name: 'Sam Greenwood',
                phone: '0423350768',
                email: 'sam@samgreenwood.me'
            ),
            idr: new IDR(
                address: '1a/262 Marion Road Netley SA 5037',
                email: 'idr@nodifi.com.au',
                phone: '0400000000'
            )
        );
    }
    /**
     * @test
     *
     * @group DocumentGeneration-PrivacyDisclosure
     */
    public function it_generates_a_privacy_document()
    {
        $privacy = $this->privacy();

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
        $privacy = $this->privacy();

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
        $creditGuideAndQuote = $this->creditGuideAndQuote();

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
        Storage::fake();

        $creditProposalDisclosureDocument = new CreditProposalDisclosureDocument(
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

        $documents = $this->app->make(Documents::class);

        $filename = Uuid::uuid4().'.pdf';
        $documents->generatePdf($creditProposalDisclosureDocument)->save($filename);
        $contents = $documents->content();

        Storage::assertExists($filename);
        $this->assertIsString($contents);
        $this->assertFileExists(Storage::path($filename));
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
