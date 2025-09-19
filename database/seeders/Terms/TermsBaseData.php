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

use App\Models\Application\Term;

class TermsBaseData
{
    public const TERMS = [
        /*
         *
         *  test
         *
         */

        [
            'slug' => 'test-1',
            'description' => 'Test term 1',
            'content' => 'test/test-term-1.jsonc',
        ],
        [
            'slug' => 'test-2',
            'description' => 'Test term 2',
            'content' => 'test/test-term-2.jsonc',
        ],
        [
            'slug' => 'test-3',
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
            'slug' => 'plenti-privacy-001',
            'description' => null,
            'content' => 'plenti/plenti-privacy-001.jsonc',
        ],
        [
            'slug' => 'plenti-credit-reporting-001',
            'description' => null,
            'content' => 'plenti/plenti-credit-reporting-001.jsonc',
        ],
        [
            'slug' => 'plenti-credit-guide-001',
            'description' => null,
            'content' => 'plenti/plenti-credit-guide-001.jsonc',
        ],
        [
            'slug' => 'plenti-balloon-001',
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
            'slug' => 'now-accuracy-001',
            'description' => '*single application',
            'content' => 'now/now-accuracy-001.jsonc',
        ],
        [
            'slug' => 'now-privacy-001',
            'description' => '*single application',
            'content' => 'now/now-privacy-001.jsonc',
        ],
        [
            'slug' => 'now-discretionary-expenses-001',
            'description' => '*single application',
            'content' => 'now/now-discretionary-expenses-001.jsonc',
        ],
        [
            'slug' => 'now-electronic-communication-001',
            'description' => '*single application',
            'content' => 'now/now-electronic-communication-001.jsonc',
        ],
        [
            'slug' => 'now-equifax-verification-exchange-001',
            'description' => '*single application',
            'content' => 'now/now-equifax-verification-exchange-001.jsonc',
        ],
        [
            'slug' => 'now-access-001',
            'description' => '*single application',
            'content' => 'now/now-access-001.jsonc',
        ],

        // now - joint

        [
            'slug' => 'now-accuracy-002',
            'description' => '*joint application',
            'content' => 'now/now-accuracy-002.jsonc',
        ],
        [
            'slug' => 'now-privacy-002',
            'description' => '*joint application',
            'content' => 'now/now-privacy-002.jsonc',
        ],
        [
            'slug' => 'now-discretionary-expenses-002',
            'description' => '*joint application',
            'content' => 'now/now-discretionary-expenses-002.jsonc',
        ],
        [
            'slug' => 'now-electronic-communication-002',
            'description' => '*joint application',
            'content' => 'now/now-electronic-communication-002.jsonc',
        ],
        [
            'slug' => 'now-equifax-verification-exchange-002',
            'description' => '*joint application',
            'content' => 'now/now-equifax-verification-exchange-002.jsonc',
        ],
        [
            'slug' => 'now-access-002',
            'description' => '*joint application',
            'content' => 'now/now-access-002.jsonc',
        ],

        // society one pl-submission
        [
            'slug' => 'society-privacy-disclosure-001',
            'description' => '',
            'content' => 'society/society-privacy-disclosure-001.jsonc',
        ],
        [
            'slug' => 'society-credit-check-001',
            'description' => '',
            'content' => 'society/society-credit-check-001.jsonc',
        ],

        // b2c summary
        [
            'slug' => 'b2c-summary-accuracy-001',
            'description' => 'Single. Used on b2c applications on the summary page',
            'content' => 'b2c-summary/b2c-summary-accuracy-001.jsonc',
        ],
        [
            'slug' => 'b2c-summary-accuracy-002',
            'description' => 'Joint. Used on b2c applications on the summary page',
            'content' => 'b2c-summary/b2c-summary-accuracy-002.jsonc',
        ],
        [
            'slug' => 'b2c-summary-equifax-001',
            'description' => 'Single. Used on b2c applications on the summary page',
            'content' => 'b2c-summary/b2c-summary-equifax-001.jsonc',
        ],
        [
            'slug' => 'b2c-summary-equifax-002',
            'description' => 'Joint. Used on b2c applications on the summary page',
            'content' => 'b2c-summary/b2c-summary-equifax-002.jsonc',
        ],

        // Pepper
        [
            'slug' => 'pepper-broker-declaration-001',
            'description' => '',
            'content' => 'pepper/pepper-broker-declaration-001.jsonc',
        ],
        [
            'slug' => 'pepper-privacy-001',
            'description' => 'Single and Joint Application',
            'content' => 'pepper/pepper-privacy-001.jsonc',
        ],
        // Wisr
        [
            'slug' => 'wisr-meets-eligibility-001',
            'description' => '',
            'content' => 'wisr/wisr-meets-eligibility-001.jsonc',
        ],
        [
            'slug' => 'wisr-privacy-consent-001',
            'description' => '',
            'content' => 'wisr/wisr-privacy-consent-001.jsonc',
        ],
        [
            'slug' => 'wisr-access-seeker-001',
            'description' => '',
            'content' => 'wisr/wisr-access-seeker-001.jsonc',
        ],
        [
            'slug' => 'wisr-legal-authority-001',
            'description' => '',
            'content' => 'wisr/wisr-legal-authority-001.jsonc',
        ],
        [
            'slug' => 'wisr-identity-check-001',
            'description' => '',
            'content' => 'wisr/wisr-identity-check-001.jsonc',
        ],
        [
            'slug' => 'wisr-electronic-communication-001',
            'description' => '',
            'content' => 'wisr/wisr-electronic-communication-001.jsonc',
        ],
        [
            'slug' => 'wisr-hard-credit-enquiry-001',
            'description' => '',
            'content' => 'wisr/wisr-hard-credit-enquiry-001.jsonc',
        ],
        [
            'slug' => 'wisr-acknowledge-wisr-criteria-001',
            'description' => '',
            'content' => 'wisr/wisr-acknowledge-wisr-criteria-001.jsonc',
        ],
        [
            'slug' => 'wisr-acknowledge-wisr-criteria-001',
            'description' => '',
            'content' => 'wisr/wisr-acknowledge-wisr-criteria-001.jsonc',
        ],
        [
            'slug' => 'wisr-acknowledge-wisr-criteria-001',
            'description' => '',
            'content' => 'wisr/wisr-acknowledge-wisr-criteria-001.jsonc',
        ],

        // Submit to Lender via API  Submission Acknowledgements

        [
            'slug' => 'privacy-disclosure-statements',
            'description' => '',
            'content' => 'submission-acknowledgements/privacy-disclosure-statements.jsonc',
        ],
        [
            'slug' => 'privacy-disclosure-and-credit-guide-and-quote',
            'description' => '',
            'content' => 'submission-acknowledgements/privacy-disclosure-and-credit-guide-and-quote.jsonc',
        ],
        [
            'slug' => 'cpd',
            'description' => '',
            'content' => 'submission-acknowledgements/cpd.jsonc',
        ],
        [
            'slug' => 'bid',
            'description' => '',
            'content' => 'submission-acknowledgements/bid.jsonc',
        ],

        // Generic portal terms

        [
            'slug' => 'portal-terms-of-use-and-privacy-policy',
            'description' => 'Acknowledgement of the portal terms of use and privacy policy',
            'content' => 'portal/terms-of-use-and-privacy-policy.jsonc',
        ],

        // Documents collection terms.

        [
            'slug' => Term::DOCUMENTS_COLLECTION_TERM_SLUG,
            'description' => 'Acknowledgement of the documents collection terms of use and privacy policy.',
            'content' => Term::DOCUMENTS_COLLECTION_TERM_SLUG.'.jsonc',
        ],

        // Compliance terms.

        [
            'slug' => Term::BID_DOCUMENT_MANUALLY_SIGNED_SLUG,
            'description' => 'BID document has manually been signed and filed against the application.',
            'content' => Term::BID_DOCUMENT_MANUALLY_SIGNED_SLUG.'.jsonc',
        ],
        [
            'slug' => Term::PRIVACY_AND_CREDIT_GUIDE_QUOTE_MANUALLY_SIGNED_SLUG,
            'description' => 'Privacy disclosure and credit guide and quote has manually been signed and filed against the application.',
            'content' => Term::PRIVACY_AND_CREDIT_GUIDE_QUOTE_MANUALLY_SIGNED_SLUG.'.jsonc',
        ],
        [
            'slug' => Term::PRIVACY_MANUALLY_SIGNED_SLUG,
            'description' => 'Privacy disclosure has manually been signed and filed against the application.',
            'content' => Term::PRIVACY_MANUALLY_SIGNED_SLUG.'.jsonc',
        ],
    ];
}
