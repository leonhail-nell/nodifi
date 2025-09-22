<?php

/*
 *
 * BaseData (for use in TermSeeder)
 *
 * IMPORTANT!
 *
 * DO NOT change 'slug' or 'content' once records are seeded on production
 * - Changing 'slug' value WILL BREAK references in the seeding and in API client consumption).
 * - Changing 'content' value WILL BREAK the validity of existing 'commitments' records that reference the existing 'terms' records in the database
 *
 * The order of the array elements is inconsequential. So array elements (records) CAN be added in between existing array elements in this file, to keep the file organised.
 *
 *
 */

namespace Database\Seeders\Terms;

use App\Enums\TermSlug;

class TermsBaseData
{
    public const TERMS = [
        /*
         *
         *  test
         *
         */

        [
            'slug' => TermSlug::Test1->value,
            'description' => 'Test term 1',
            'content' => 'test/test-term-1.jsonc',
        ],
        [
            'slug' => TermSlug::Test2->value,
            'description' => 'Test term 2',
            'content' => 'test/test-term-2.jsonc',
        ],
        [
            'slug' => TermSlug::Test3->value,
            'description' => 'Test term 3',
            'content' => 'test/test-term-3.jsonc',
        ],

        /*
         *
         *  plenti
         *
         */

        // plenti - individual

        [
            'slug' => TermSlug::PlentiPrivacy001->value,
            'description' => null,
            'content' => 'plenti/plenti-privacy-001.jsonc',
        ],
        [
            'slug' => TermSlug::PlentiCreditReporting001->value,
            'description' => null,
            'content' => 'plenti/plenti-credit-reporting-001.jsonc',
        ],
        [
            'slug' => TermSlug::PlentiCreditGuide001->value,
            'description' => null,
            'content' => 'plenti/plenti-credit-guide-001.jsonc',
        ],
        [
            'slug' => TermSlug::PlentiBalloon001->value,
            'description' => 'Plenti Asset where there is a balloon',
            'content' => 'plenti/plenti-balloon-001.jsonc',
        ],

        /*
         *
         *  now
         *
         */

        // now - individual

        [
            'slug' => TermSlug::NowAccuracy001->value,
            'description' => '*single application',
            'content' => 'now/now-accuracy-001.jsonc',
        ],
        [
            'slug' => TermSlug::NowPrivacy001->value,
            'description' => '*single application',
            'content' => 'now/now-privacy-001.jsonc',
        ],
        [
            'slug' => TermSlug::NowDiscretionaryExpenses001->value,
            'description' => '*single application',
            'content' => 'now/now-discretionary-expenses-001.jsonc',
        ],
        [
            'slug' => TermSlug::NowElectronicCommunication001->value,
            'description' => '*single application',
            'content' => 'now/now-electronic-communication-001.jsonc',
        ],
        [
            'slug' => TermSlug::NowEquifaxVerificationExchange001->value,
            'description' => '*single application',
            'content' => 'now/now-equifax-verification-exchange-001.jsonc',
        ],
        [
            'slug' => TermSlug::NowAccess001->value,
            'description' => '*single application',
            'content' => 'now/now-access-001.jsonc',
        ],

        // now - joint

        [
            'slug' => TermSlug::NowAccuracy002->value,
            'description' => '*joint application',
            'content' => 'now/now-accuracy-002.jsonc',
        ],
        [
            'slug' => TermSlug::NowPrivacy002->value,
            'description' => '*joint application',
            'content' => 'now/now-privacy-002.jsonc',
        ],
        [
            'slug' => TermSlug::NowDiscretionaryExpenses002->value,
            'description' => '*joint application',
            'content' => 'now/now-discretionary-expenses-002.jsonc',
        ],
        [
            'slug' => TermSlug::NowElectronicCommunication002->value,
            'description' => '*joint application',
            'content' => 'now/now-electronic-communication-002.jsonc',
        ],
        [
            'slug' => TermSlug::NowEquifaxVerificationExchange002->value,
            'description' => '*joint application',
            'content' => 'now/now-equifax-verification-exchange-002.jsonc',
        ],
        [
            'slug' => TermSlug::NowAccess002->value,
            'description' => '*joint application',
            'content' => 'now/now-access-002.jsonc',
        ],

        // society one pl-submission
        [
            'slug' => TermSlug::SocietyPrivacyDisclosure001->value,
            'description' => '',
            'content' => 'society/society-privacy-disclosure-001.jsonc',
        ],
        [
            'slug' => TermSlug::SocietyCreditCheck001->value,
            'description' => '',
            'content' => 'society/society-credit-check-001.jsonc',
        ],

        // b2c summary
        [
            'slug' => TermSlug::B2cSummaryAccuracy001->value,
            'description' => 'Single. Used on b2c applications on the summary page',
            'content' => 'b2c-summary/b2c-summary-accuracy-001.jsonc',
        ],
        [
            'slug' => TermSlug::B2cSummaryAccuracy002->value,
            'description' => 'Joint. Used on b2c applications on the summary page',
            'content' => 'b2c-summary/b2c-summary-accuracy-002.jsonc',
        ],
        [
            'slug' => TermSlug::B2cSummaryEquifax001->value,
            'description' => 'Single. Used on b2c applications on the summary page',
            'content' => 'b2c-summary/b2c-summary-equifax-001.jsonc',
        ],
        [
            'slug' => TermSlug::B2cSummaryEquifax002->value,
            'description' => 'Joint. Used on b2c applications on the summary page',
            'content' => 'b2c-summary/b2c-summary-equifax-002.jsonc',
        ],

        // Pepper
        [
            'slug' => TermSlug::PepperBrokerDeclaration001->value,
            'description' => '',
            'content' => 'pepper/pepper-broker-declaration-001.jsonc',
        ],
        [
            'slug' => TermSlug::PepperPrivacy001->value,
            'description' => 'Single and Joint Application',
            'content' => 'pepper/pepper-privacy-001.jsonc',
        ],
        // Wisr
        [
            'slug' => TermSlug::WisrMeetsEligibility001->value,
            'description' => '',
            'content' => 'wisr/wisr-meets-eligibility-001.jsonc',
        ],
        [
            'slug' => TermSlug::WisrPrivacyConsent001->value,
            'description' => '',
            'content' => 'wisr/wisr-privacy-consent-001.jsonc',
        ],
        [
            'slug' => TermSlug::WisrAccessSeeker001->value,
            'description' => '',
            'content' => 'wisr/wisr-access-seeker-001.jsonc',
        ],
        [
            'slug' => TermSlug::WisrLegalAuthority001->value,
            'description' => '',
            'content' => 'wisr/wisr-legal-authority-001.jsonc',
        ],
        [
            'slug' => TermSlug::WisrIdentityCheck001->value,
            'description' => '',
            'content' => 'wisr/wisr-identity-check-001.jsonc',
        ],
        [
            'slug' => TermSlug::WisrElectronicCommunication001->value,
            'description' => '',
            'content' => 'wisr/wisr-electronic-communication-001.jsonc',
        ],
        [
            'slug' => TermSlug::WisrHardCreditEnquiry001->value,
            'description' => '',
            'content' => 'wisr/wisr-hard-credit-enquiry-001.jsonc',
        ],
        [
            'slug' => TermSlug::WisrAcknowledgeWisrCriteria001->value,
            'description' => '',
            'content' => 'wisr/wisr-acknowledge-wisr-criteria-001.jsonc',
        ],

        // Submit to Lender via API  Submission Acknowledgements

        [
            'slug' => TermSlug::PrivacyDisclosureStatements->value,
            'description' => '',
            'content' => 'submission-acknowledgements/privacy-disclosure-statements.jsonc',
        ],
        [
            'slug' => TermSlug::PrivacyDisclosureAndCreditGuideAndQuote->value,
            'description' => '',
            'content' => 'submission-acknowledgements/privacy-disclosure-and-credit-guide-and-quote.jsonc',
        ],
        [
            'slug' => TermSlug::Cpd->value,
            'description' => '',
            'content' => 'submission-acknowledgements/cpd.jsonc',
        ],
        [
            'slug' => TermSlug::Bid->value,
            'description' => '',
            'content' => 'submission-acknowledgements/bid.jsonc',
        ],

        // Generic portal terms

        [
            'slug' => TermSlug::PortalTermsOfUseAndPrivacyPolicy->value,
            'description' => 'Acknowledgement of the portal terms of use and privacy policy',
            'content' => 'portal/terms-of-use-and-privacy-policy.jsonc',
        ],

        // Documents collection terms.

        [
            'slug' => TermSlug::DocumentCollection->value,
            'description' => 'Acknowledgement of the documents collection terms of use and privacy policy.',
            'content' => 'document-collection-terms-of-use-and-privacy-policy.jsonc',
        ],

        // Compliance terms.

        [
            'slug' => TermSlug::BidDocumentManuallySigned->value,
            'description' => 'BID document has manually been signed and filed against the application.',
            'content' => 'bid-document-manually-signed.jsonc',
        ],
        [
            'slug' => TermSlug::PrivacyAndCreditGuideQuoteManuallySigned->value,
            'description' => 'Privacy disclosure and credit guide and quote has manually been signed and filed against the application.',
            'content' => 'privacy-and-credit-guide-quote-manually-signed.jsonc',
        ],
        [
            'slug' => TermSlug::PrivacyManuallySigned->value,
            'description' => 'Privacy disclosure has manually been signed and filed against the application.',
            'content' => 'privacy-manually-signed.jsonc',
        ],
    ];
}
