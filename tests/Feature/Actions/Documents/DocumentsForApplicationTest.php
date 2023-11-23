<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Documents;

use App\Actions\Documents\DocumentsForApplication;
use App\Enums\Document;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\CreditProposalDisclosure;
use App\Models\Application\Lender;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

/**
 * @group Documents
 */
class DocumentsForApplicationTest extends TenantedTestCase
{
    /** @test */
    public function it_returns_a_list_of_documents(): void
    {
        $application = Application::factory()->create();

        $user = $this->resolveActor('admin');

        $documents = DocumentsForApplication::make()->__invoke($application, $user);

        $this->assertEqualsCanonicalizing([
            Document::CreditGuideAndQuote,
            Document::BrokerageAndOriginationFeeInvoice,
            Document::PrivacyDisclosure,
            Document::TaxInvoiceRequest,
        ], $documents->toArray());
    }

    /** @test */
    public function it_returns_bid_if_available(): void
    {
        $application = Application::factory()->withBid()->create();

        $user = $this->resolveActor('admin');
        $user->userSetting->update([
            'bid' => 1,
        ]);

        $documents = DocumentsForApplication::make()->__invoke($application, $user);

        $this->assertEqualsCanonicalizing([
            Document::BestInterestDutyDocument,
            Document::CreditGuideAndQuote,
            Document::BrokerageAndOriginationFeeInvoice,
            Document::PrivacyDisclosure,
            Document::TaxInvoiceRequest,
        ], $documents->toArray());
    }

    /** @test */
    public function it_returns_cppd_if_available(): void
    {
        $user = $this->resolveActor('admin');
        $user->userSetting->update([
            'bid' => 0,
        ]);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()
            ->consumerIndividual()
            ->has(CreditProposalDisclosure::factory([
                'lender_id' => Lender::where('slug', LenderSlug::Pepper)->value('id'),
                'tmd_client_fit' => false,
                'tmd_client_recommendation_reason' => "This is a test of the computer's navigational systems.",
                'referral_payment' => true,
                'referral_partner_name' => "Sam's Loans",
                'referral_fee_estimate' => 125,
                'sent_at' => Date::now(),
            ])->current())
            ->create([
                'owner_user_id' => $user->id,
            ]);

        $documents = DocumentsForApplication::make()->__invoke($application, $user);

        $this->assertEqualsCanonicalizing([
            Document::CreditProposalDisclosureDocument,
            Document::CreditGuideAndQuote,
            Document::BrokerageAndOriginationFeeInvoice,
            Document::PrivacyDisclosure,
            Document::TaxInvoiceRequest,
        ], $documents->toArray());
    }
}
