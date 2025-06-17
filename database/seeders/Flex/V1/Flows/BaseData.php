<?php

/*
 *
 * BaseData (for use in FlowSeeder)
 *
 * IMPORTANT!
 *
 * ONCE A FLOW IS ON PRODUCTION
 *
 * DO NOT edit existing flows. This can break references to existing record ids.
 * - DO NOT edit existing json data once the flow has been seeded on production.
 * - DO NOT change the json file that a flow uses.
 *
 * To add a flow:
 * Create a new json file (or duplicate and rename an existing one) then make a new entry in the FLOWS const to point to it
 *
 * To edit a flow:
 * DO NOT EDIT FLOWS ON PRODUCTION.
 * If you want to make an update to an existing flow, duplicate the json file into a new file, then make a new entry in the FLOWS const to point to it.
 *
 * To remove a flow:
 * DO NOT REMOVE FLOWS ON PRODUCTION.
 *
 * PRE-PRODUCTION DEVELOPEMENT
 *
 * If you are working on a flow that HAS NOT YET BEEN DEPLOYED TO PRODUCTION, and you want to refesh its seeding,
 * the FlowSeeder wont allow this because it won't let you change existing flows.
 * However, you can go into the database and delete the seeded 'flows' record (this will cascade delete the supporting table records also, steps, blocks etc)
 * You can then make updates to the json or FLOWS config and re-seed as if it were a new flow.
 *
 * WIP - We will be introducing a versioning system so to help manage and reference flows.
 *
 * Read more here: https://positivegroup.atlassian.net/browse/FLEX1-854
 *
 */

namespace Database\Seeders\Flex\V1\Flows;

class BaseData
{
    public const FLOWS = [
        [
            'slug' => 'phpunit-test-1',
            'description' => 'Do not remove. Is original test flow (used to be flex-1-test-1). Used in unit tests.',
            'config' => 'test/phpunit-test-1.json',
        ],
        [
            'slug' => 'paul-test-1',
            'description' => "Test import from Paul's my-flow-app-59 test flow.",
            'config' => 'test/paul-test-1.json',
        ],
        [
            'slug' => 'paul-test-2',
            'description' => "Test import from Paul's my-flow-app-59 test flow. Steps re-arranged.",
            'config' => 'test/paul-test-2.json',
        ],
        [
            'slug' => 'paul-test-2',
            'description' => "Test import from Paul's my-flow-app-59 test flow. Steps re-arranged.",
            'config' => 'test/paul-test-2.json',
        ],
        [
            'slug' => 'paul-test-4',
            'description' => "Test import from Paul's my-flow-app-59 test flow. Steps and layouts changed.",
            'config' => 'test/paul-test-4.json',
        ],
        [
            'slug' => 'b2b-consumer-asset',
            'description' => 'B2B full application for consumer asset loans.',
            'config' => 'b2b/b2b-consumer-asset.json',
        ],
        [
            'slug' => 'b2b-consumer-personal',
            'description' => 'B2B full application for consumer personal loans.',
            'config' => 'b2b/b2b-consumer-personal.json',
        ],
        [
            'slug' => 'flow-1',
            'description' => 'B2C flow 1 application for consumer asset loans.',
            'config' => 'b2c/flow-1.json',
        ],
        [
            'slug' => 'dave-test-1',
            'description' => "Dave's test flow 1.",
            'config' => 'test/dave-test-1.json',
        ],
        [
            'slug' => 'appable-test-1',
            'description' => 'Test for Appable subscription.',
            'config' => 'test/appable-test-1.json',
        ],
        [
            'slug' => 'paul-test-5',
            'description' => 'Duplicate of Paul Test 4 but all use FullWidth layout and each page has a StepIndicator1',
            'config' => 'test/paul-test-5.json',
        ],
        [
            'slug' => 'flow-2',
            'description' => 'B2C flow 2 application for consumer asset loans. FullWidth layout and each page has a StepIndicator1',
            'config' => 'b2c/flow-2.json',
        ],
        [
            'slug' => 'flow-2-1',
            'description' => 'B2C flow 2 application for consumer asset loans. FullWidth layout and each page has a StepIndicator1. Short label names.',
            'config' => 'b2c/flow-2-1.json',
        ],
        [
            'slug' => 'flow-3',
            'description' => 'B2C flow 3 application for consumer asset loans. FullWidth layout and each page has a StepIndicator1. Short label names. With StepHeader1 components.',
            'config' => 'b2c/flow-3.json',
        ],
        [
            'slug' => 'menu-test-1',
            'description' => 'Clone of the b2b-consumer-personal flow. Menu button settings changed to test single toggle.',
            'config' => 'test/menu-test-1.json',
        ],
        [
            'slug' => 'flow-4',
            'description' => 'B2C flow 4 application for consumer asset loans. FullWidth layout and each page has a StepIndicator1. Designed to obtain details needed for Equifax credit check.',
            'config' => 'b2c/flow-4.json',
        ],
        [
            'slug' => 'flow-3-1',
            'description' => 'B2C flow 3 application for consumer asset loans. FullWidth layout and each page has a StepIndicator1. Short label names. With StepHeader1 components. Apply step only has 1 block/component (CallToAction1).',
            'config' => 'b2c/flow-3-1.json',
        ],
        [
            'slug' => 'flow-4-1',
            'description' => 'B2C flow 4 application for consumer asset loans. FullWidth layout and each page has a StepIndicator1. Designed to obtain details needed for Equifax credit check. Apply step only has 1 block/component (CallToAction2).',
            'config' => 'b2c/flow-4-1.json',
        ],
        [
            'slug' => 'flow-5-1',
            'description' => 'B2C flow 5 application for consumer asset loans. Is flow-4-1 but uses the older ResidentialHistoryEditor and EmploymentHistoryEditor components from flow-3-1.',
            'config' => 'b2c/flow-5-1.json',
        ],
        [
            'slug' => 'flow-5',
            'description' => 'B2C flow 5 application for consumer asset loans. Is flow-4 but uses the older ResidentialHistoryEditor and EmploymentHistoryEditor components from flow-3.',
            'config' => 'b2c/flow-5.json',
        ],
        [
            'slug' => 'paul-test-6',
            'description' => 'Paul Test. B2B full application for consumer asset loans with Applicant Editor.',
            'config' => 'test/paul-test-6.json',
        ],
        [
            'slug' => 'b2b-commercial-asset',
            'description' => 'B2B full application for commercial asset loans.',
            'config' => 'b2b/b2b-commercial-asset.json',
        ],
        [
            'slug' => 'b2b-commercial-funding',
            'description' => 'B2B full application for commercial business funding loans.',
            'config' => 'b2b/b2b-commercial-funding.json',
        ],
        // JOY: Temporarily used the menu-test-1.json for seeder
        [
            'slug' => 'quick-quote-1',
            'description' => 'Quick Quote Form',
            'config' => 'test/menu-test-1.json',
        ],
        [
            'slug' => 'pre-approval-1',
            'description' => 'Pre Approval Form',
            'config' => 'test/menu-test-1.json',
        ],
        [
            'slug' => 'credit-check-1',
            'description' => 'Credit Check Form',
            'config' => 'test/menu-test-1.json',
        ],
        [
            'slug' => 'start-quote-1',
            'description' => 'Start Quote Form',
            'config' => 'test/menu-test-1.json',
        ],
        [
            'slug' => 'tick-n-flick-1',
            'description' => 'Tick n Flick Form',
            'config' => 'test/menu-test-1.json',
        ],
        [
            'slug' => 'scenario-1',
            'description' => 'Scenario Form',
            'config' => 'test/menu-test-1.json',
        ],
        [
            'slug' => 'b2b-consumer-asset-bid',
            'description' => 'B2B full application for consumer asset loans (BID).',
            'config' => 'b2b/b2b-consumer-asset-bid.json',
        ],
        [
            'slug' => 'b2b-consumer-personal-bid',
            'description' => 'B2B full application for consumer personal loans (BID).',
            'config' => 'b2b/b2b-consumer-personal-bid.json',
        ],
        [
            'slug' => 'leon-test-1',
            'description' => 'Leon Test. Based off paul test 6. With AppSubmitter1 as final step component',
            'config' => 'test/leon-test-1.json',
        ],
        [
            'slug' => 'b2b-commercial-individual-asset',
            'description' => 'B2B full application for commercial asset loans where primary applicant is an individual (e.g. Sole Trader or PAYG Chattel Mortgage).',
            'config' => 'b2b/b2b-commercial-individual-asset.json',
        ],
        [
            'slug' => 'b2b-commercial-individual-funding',
            'description' => 'B2B full application for commercial business funding loans where primary applicant is an individual (e.g. Sole Trader or PAYG Chattel Mortgage).',
            'config' => 'b2b/b2b-commercial-individual-funding.json',
        ],
        [
            'slug' => 'b2c-consumer-asset',
            'description' => 'B2C full application for consumer asset loans.',
            'config' => 'b2c/b2c-consumer-asset.json',
        ],
        [
            'slug' => 'b2c-consumer-personal',
            'description' => 'B2C full application for consumer personal loans.',
            'config' => 'b2c/b2c-consumer-personal.json',
        ],
        [
            'slug' => 'b2c-commercial-asset',
            'description' => 'B2C full application for commercial asset loans.',
            'config' => 'b2c/b2c-commercial-asset.json',
        ],
        [
            'slug' => 'b2c-commercial-funding',
            'description' => 'B2C full application for commercial business funding loans.',
            'config' => 'b2c/b2c-commercial-funding.json',
        ],
        [
            'slug' => 'b2c-commercial-individual-asset',
            'description' => 'B2C full application for commercial asset loans where primary applicant is an individual (e.g. Sole Trader or PAYG Chattel Mortgage).',
            'config' => 'b2c/b2c-commercial-individual-asset.json',
        ],
        [
            'slug' => 'b2c-commercial-individual-funding',
            'description' => 'B2C full application for commercial business funding loans where primary applicant is an individual (e.g. Sole Trader or PAYG Chattel Mortgage).',
            'config' => 'b2c/b2c-commercial-individual-funding.json',
        ],
        [
            'slug' => 'paul-test-7',
            'description' => 'NEW Online Loans Theme. B2C flow 3 application for consumer asset loans. FullWidth layout and each page has a StepIndicator2. Short label names. With StepHeader1 components. Apply step only has 1 block/component (CallToAction1).',
            'config' => 'test/paul-test-7.json',
        ],
        [
            'slug' => 'flow-3-2',
            'description' => 'B2C flow 3 application for consumer asset loans. FullWidth layout and each page has a StepIndicator1. Short label names. With StepHeader1 components. Apply step only has 1 block/component (CallToAction1). StepIndicator is fixed in Header, not in the scrollable Page.',
            'config' => 'b2c/flow-3-2.json',
        ],
        [
            'slug' => 'flow-5-2',
            'description' => 'B2C flow 5 application for consumer asset loans. Is flow-4-1 but uses the older ResidentialHistoryEditor and EmploymentHistoryEditor components from flow-3-1. StepIndicator is fixed in Header, not in the scrollable Page.',
            'config' => 'b2c/flow-5-2.json',
        ],
        [
            'slug' => 'flow-3-3',
            'description' => 'B2C flow 3 application for consumer asset loans. FullWidth layout and each page has a StepIndicator1. Short label names. With StepHeader1 components. Apply step only has 1 block/component (CallToAction1). StepIndicator is fixed in Header, not in the scrollable Page. StepHeader2 used for page headers.',
            'config' => 'b2c/flow-3-3.json',
        ],
        [
            'slug' => 'flow-5-3',
            'description' => 'B2C flow 5 application for consumer asset loans. Is flow-4-1 but uses the older ResidentialHistoryEditor and EmploymentHistoryEditor components from flow-3-1. StepIndicator is fixed in Header, not in the scrollable Page. StepHeader2 used for page headers.',
            'config' => 'b2c/flow-5-3.json',
        ],
        [
            'slug' => 'flow-3-4',
            'description' => 'B2C flow 3 application for consumer asset loans. Updated QuoteResult2 Component.',
            'config' => 'b2c/flow-3-4.json',
        ],
        [
            'slug' => 'flow-5-4',
            'description' => 'B2C flow 5 application for consumer asset loans. Updated QuoteResult2 Component.',
            'config' => 'b2c/flow-5-4.json',
        ],
        [
            'slug' => 'b2c-consumer-asset-1',
            'description' => 'B2C full application for consumer asset loans.',
            'config' => 'b2c/b2c-consumer-asset-1.json',
        ],
        [
            'slug' => 'b2c-consumer-personal-1',
            'description' => 'B2C full application for consumer personal loans.',
            'config' => 'b2c/b2c-consumer-personal-1.json',
        ],
        [
            'slug' => 'b2c-commercial-asset-1',
            'description' => 'B2C full application for commercial asset loans.',
            'config' => 'b2c/b2c-commercial-asset-1.json',
        ],
        [
            'slug' => 'b2c-commercial-funding-1',
            'description' => 'B2C full application for commercial business funding loans.',
            'config' => 'b2c/b2c-commercial-funding-1.json',
        ],
        [
            'slug' => 'b2c-commercial-individual-asset-1',
            'description' => 'B2C full application for commercial asset loans where primary applicant is an individual (e.g. Sole Trader or PAYG Chattel Mortgage).',
            'config' => 'b2c/b2c-commercial-individual-asset-1.json',
        ],
        [
            'slug' => 'b2c-commercial-individual-funding-1',
            'description' => 'B2C full application for commercial business funding loans where primary applicant is an individual (e.g. Sole Trader or PAYG Chattel Mortgage).',
            'config' => 'b2c/b2c-commercial-individual-funding-1.json',
        ],

        // b2b v2

        [
            'slug' => 'b2b-commercial-asset-2',
            'description' => 'B2B full application for commercial asset loans.',
            'config' => 'b2b/b2b-commercial-asset-2.json',
        ],
        [
            'slug' => 'b2b-commercial-funding-2',
            'description' => 'B2B full application for commercial funding loans.',
            'config' => 'b2b/b2b-commercial-funding-2.json',
        ],
        [
            'slug' => 'b2b-commercial-individual-asset-2',
            'description' => 'B2B full application for commercial individual-asset loans.',
            'config' => 'b2b/b2b-commercial-individual-asset-2.json',
        ],
        [
            'slug' => 'b2b-commercial-individual-funding-2',
            'description' => 'B2B full application for commercial individual-funding loans.',
            'config' => 'b2b/b2b-commercial-individual-funding-2.json',
        ],
        [
            'slug' => 'b2b-consumer-asset-2',
            'description' => 'B2B full application for consumer asset loans.',
            'config' => 'b2b/b2b-consumer-asset-2.json',
        ],
        [
            'slug' => 'b2b-consumer-personal-2',
            'description' => 'B2B full application for consumer personal loans.',
            'config' => 'b2b/b2b-consumer-personal-2.json',
        ],
        [
            'slug' => 'b2b-consumer-asset-bid-2',
            'description' => 'B2B full application for consumer asset bid loans.',
            'config' => 'b2b/b2b-consumer-asset-bid-2.json',
        ],
        [
            'slug' => 'b2b-consumer-personal-bid-2',
            'description' => 'B2B full application for consumer personal bid loans.',
            'config' => 'b2b/b2b-consumer-personal-bid-2.json',
        ],

        // b2c v2

        [
            'slug' => 'b2c-commercial-asset-2',
            'description' => 'B2C full application for commercial asset loans.',
            'config' => 'b2c/b2c-commercial-asset-2.json',
        ],
        [
            'slug' => 'b2c-commercial-funding-2',
            'description' => 'B2C full application for commercial funding loans.',
            'config' => 'b2c/b2c-commercial-funding-2.json',
        ],
        [
            'slug' => 'b2c-commercial-individual-asset-2',
            'description' => 'B2C full application for commercial individual-asset loans.',
            'config' => 'b2c/b2c-commercial-individual-asset-2.json',
        ],
        [
            'slug' => 'b2c-commercial-individual-funding-2',
            'description' => 'B2C full application for commercial individual-funding loans.',
            'config' => 'b2c/b2c-commercial-individual-funding-2.json',
        ],
        [
            'slug' => 'b2c-consumer-asset-2',
            'description' => 'B2C full application for consumer asset loans.',
            'config' => 'b2c/b2c-consumer-asset-2.json',
        ],
        [
            'slug' => 'b2c-consumer-personal-2',
            'description' => 'B2C full application for consumer personal loans.',
            'config' => 'b2c/b2c-consumer-personal-2.json',
        ],

        // b2c v3

        [
            'slug' => 'b2c-commercial-asset-3',
            'description' => 'B2C full application for commercial asset loans with Tags.',
            'config' => 'b2c/b2c-commercial-asset-3.json',
        ],
        [
            'slug' => 'b2c-commercial-funding-3',
            'description' => 'B2C full application for commercial funding loans with Tags.',
            'config' => 'b2c/b2c-commercial-funding-3.json',
        ],
        [
            'slug' => 'b2c-commercial-individual-asset-3',
            'description' => 'B2C full application for commercial individual-asset loans with Tags.',
            'config' => 'b2c/b2c-commercial-individual-asset-3.json',
        ],
        [
            'slug' => 'b2c-commercial-individual-funding-3',
            'description' => 'B2C full application for commercial individual-funding loans with Tags.',
            'config' => 'b2c/b2c-commercial-individual-funding-3.json',
        ],
        [
            'slug' => 'b2c-consumer-asset-3',
            'description' => 'B2C full application for consumer asset loans with Tags.',
            'config' => 'b2c/b2c-consumer-asset-3.json',
        ],
        [
            'slug' => 'b2c-consumer-personal-3',
            'description' => 'B2C full application for consumer personal loans with Tags.',
            'config' => 'b2c/b2c-consumer-personal-3.json',
        ],

        //

        [
            'slug' => 'flow-5-5',
            'description' => 'B2C flow 5 application for consumer asset loans. QuoteResult2 component settings: hideLenderNames=0, customerDiscountRate=1.0, originationFee=495.00.',
            'config' => 'b2c/flow-5-5.json',
        ],
        [
            'slug' => 'flow-5-6',
            'description' => 'B2C flow 5 application for consumer asset loans. QuoteResult2 component settings: hideLenderNames=1, customerDiscountRate=1.0, originationFee=495.00.',
            'config' => 'b2c/flow-5-6.json',
        ],
        [
            'slug' => 'flow-5-7',
            'description' => 'B2C flow 5 application for consumer asset loans. QuoteResult2 component settings: hideLenderNames=1, customerDiscountRate=1.0, originationFee=495.00.',
            'config' => 'b2c/flow-5-7.json',
        ],

        // FLEX1-5190

        [
            'slug' => 'flow-6-1',
            'description' => 'B2C flow 6 application for consumer asset loans with Purchase step. Steps: Purchase, Residential, Employment, Credit History, Quote, You, Submit.',
            'config' => 'b2c/flow-6-1.json',
        ],
        [
            'slug' => 'flow-6-2',
            'description' => 'B2C flow 6 application for consumer asset loans without Purchase step. Quote step requires purchase data to be set prior to flow. Steps: Residential, Employment, Credit History, Quote, You, Submit.',
            'config' => 'b2c/flow-6-2.json',
        ],
        [
            'slug' => 'flow-7-1',
            'description' => 'B2C flow 7 application for consumer asset loans with Purchase step. Steps: Purchase, Residential, Employment, You, Quote, Submit.',
            'config' => 'b2c/flow-7-1.json',
        ],
        [
            'slug' => 'flow-7-2',
            'description' => 'B2C flow 7 application for consumer asset loans without Purchase step. Quote step requires purchase data to be set prior to flow. Steps: Residential, Employment, You, Quote, Submit.',
            'config' => 'b2c/flow-7-2.json',
        ],

        // FLEX1-5307

        [
            'slug' => 'flow-6-1-1',
            'description' => 'B2C flow 6 application for consumer asset loans with Purchase step. Steps: Purchase, Residential, Employment, Credit History, Quote, You, Submit. HIDDEN LENDER.',
            'config' => 'b2c/flow-6-1-1.json',
        ],
        [
            'slug' => 'flow-6-2-1',
            'description' => 'B2C flow 6 application for consumer asset loans without Purchase step. Quote step requires purchase data to be set prior to flow. Steps: Residential, Employment, Credit History, Quote, You, Submit. HIDDEN LENDER.',
            'config' => 'b2c/flow-6-2-1.json',
        ],
        [
            'slug' => 'flow-7-1-1',
            'description' => 'B2C flow 7 application for consumer asset loans with Purchase step. Steps: Purchase, Residential, Employment, You, Quote, Submit. HIDDEN LENDER.',
            'config' => 'b2c/flow-7-1-1.json',
        ],
        [
            'slug' => 'flow-7-2-1',
            'description' => 'B2C flow 7 application for consumer asset loans without Purchase step. Quote step requires purchase data to be set prior to flow. Steps: Residential, Employment, You, Quote, Submit. HIDDEN LENDER.',
            'config' => 'b2c/flow-7-2-1.json',
        ],

        // FLEX1-5006
        [
            'slug' => 'flow-8-1',
            'description' => 'B2C flow 8. Online Loans - Mini App. Dynamic Fields.',
            'config' => 'b2c/flow-8-1.json',
        ],

        // FLEX1-5857 (allPreviousStepsAreValid convert to BE)
        [
            'slug' => 'b2b-consumer-asset-3',
            'description' => 'B2C flow 8. Online Loans - Mini App. Dynamic Fields.',
            'config' => 'b2b/b2b-consumer-asset-3.json',
        ],
        [
            'slug' => 'b2b-consumer-personal-3',
            'description' => 'B2C flow 8. Online Loans - Mini App. Dynamic Fields.',
            'config' => 'b2b/b2b-consumer-personal-3.json',
        ],
        [
            'slug' => 'b2b-commercial-asset-3',
            'description' => 'B2C flow 8. Online Loans - Mini App. Dynamic Fields.',
            'config' => 'b2b/b2b-commercial-asset-3.json',
        ],
        [
            'slug' => 'b2b-commercial-funding-3',
            'description' => 'B2C flow 8. Online Loans - Mini App. Dynamic Fields.',
            'config' => 'b2b/b2b-commercial-funding-3.json',
        ],
        [
            'slug' => 'b2b-commercial-individual-asset-3',
            'description' => 'B2C flow 8. Online Loans - Mini App. Dynamic Fields.',
            'config' => 'b2b/b2b-commercial-individual-asset-3.json',
        ],
        [
            'slug' => 'b2b-commercial-individual-funding-3',
            'description' => 'B2C flow 8. Online Loans - Mini App. Dynamic Fields.',
            'config' => 'b2b/b2b-commercial-individual-funding-3.json',
        ],
        [
            'slug' => 'b2b-consumer-personal-bid-3',
            'description' => 'B2C flow 8. Online Loans - Mini App. Dynamic Fields.',
            'config' => 'b2b/b2b-consumer-personal-bid-3.json',
        ],
        [
            'slug' => 'b2b-consumer-asset-bid-3',
            'description' => 'B2C flow 8. Online Loans - Mini App. Dynamic Fields.',
            'config' => 'b2b/b2b-consumer-asset-bid-3.json',
        ],
        [
            'slug' => 'b2c-consumer-asset-4',
            'description' => 'B2C flow 8. Online Loans - Mini App. Dynamic Fields.',
            'config' => 'b2c/b2c-consumer-asset-4.json',
        ],
        [
            'slug' => 'b2c-consumer-personal-4',
            'description' => 'B2C flow 8. Online Loans - Mini App. Dynamic Fields.',
            'config' => 'b2c/b2c-consumer-personal-4.json',
        ],
        [
            'slug' => 'b2c-commercial-asset-4',
            'description' => 'B2C flow 8. Online Loans - Mini App. Dynamic Fields.',
            'config' => 'b2c/b2c-commercial-asset-4.json',
        ],
        [
            'slug' => 'b2c-commercial-funding-4',
            'description' => 'B2C flow 8. Online Loans - Mini App. Dynamic Fields.',
            'config' => 'b2c/b2c-commercial-funding-4.json',
        ],
        [
            'slug' => 'b2c-commercial-individual-asset-4',
            'description' => 'B2C flow 8. Online Loans - Mini App. Dynamic Fields.',
            'config' => 'b2c/b2c-commercial-individual-asset-4.json',
        ],
        [
            'slug' => 'b2c-commercial-individual-funding-4',
            'description' => 'B2C flow 8. Online Loans - Mini App. Dynamic Fields.',
            'config' => 'b2c/b2c-commercial-individual-funding-4.json',
        ],
        // OL Short Flows
        [
            'slug' => 'flow-8-2',
            'description' => 'B2C flow 8 for OL short flows',
            'config' => 'b2c/flow-8-2.json',
        ],
        // version 4 Flows
        [
            'slug' => 'b2b-consumer-asset-bid-4',
            'description' => 'B2B full application for consumer asset bid loans.',
            'config' => 'b2b/b2b-consumer-asset-bid-4.json',
        ],
        [
            'slug' => 'b2b-consumer-personal-bid-4',
            'description' => 'B2B full application for consumer personal bid loans.',
            'config' => 'b2b/b2b-consumer-personal-bid-4.json',
        ],
        [
            'slug' => 'b2b-consumer-personal-4',
            'description' => 'B2B full application for consumer personal loans.',
            'config' => 'b2b/b2b-consumer-personal-4.json',
        ],
        [
            'slug' => 'b2b-consumer-asset-4',
            'description' => 'B2B full application for consumer asset loans.',
            'config' => 'b2b/b2b-consumer-asset-4.json',
        ],
        [
            'slug' => 'b2b-commercial-asset-4',
            'description' => 'B2B full application for commercial asset loans.',
            'config' => 'b2b/b2b-commercial-asset-4.json',
        ],
        [
            'slug' => 'b2b-commercial-individual-asset-4',
            'description' => 'B2B full application for commercial asset loans where primary applicant is an individual (e.g. Sole Trader or PAYG Chattel Mortgage).',
            'config' => 'b2b/b2b-commercial-individual-asset-4.json',
        ],

        // FLEX1-6747 (App Owner info)
        [
            'slug' => 'b2b-consumer-personal-5',
            'description' => 'B2B full application for consumer personal loans with app owner info in sidebar.',
            'config' => 'b2b/b2b-consumer-personal-5.json',
        ],
        [
            'slug' => 'b2b-consumer-asset-5',
            'description' => 'B2B full application for consumer asset loans with app owner info in sidebar.',
            'config' => 'b2b/b2b-consumer-asset-5.json',
        ],
        [
            'slug' => 'b2b-commercial-asset-5',
            'description' => 'B2B full application for commercial asset loans with app owner info in sidebar.',
            'config' => 'b2b/b2b-commercial-asset-5.json',
        ],
        [
            'slug' => 'b2b-commercial-funding-5',
            'description' => 'B2B full application for commercial funding loans with app owner info in sidebar.',
            'config' => 'b2b/b2b-commercial-funding-5.json',
        ],
        [
            'slug' => 'b2b-commercial-individual-asset-5',
            'description' => 'B2B full application for commercial individual asset loans with app owner info in sidebar.',
            'config' => 'b2b/b2b-commercial-individual-asset-5.json',
        ],
        [
            'slug' => 'b2b-commercial-individual-funding-5',
            'description' => 'B2B full application for commercial individual funding loans with app owner info in sidebar.',
            'config' => 'b2b/b2b-commercial-individual-funding-5.json',
        ],
        [
            'slug' => 'b2b-consumer-asset-bid-5',
            'description' => 'B2B full application for consumer asset bid loans with app owner info in sidebar.',
            'config' => 'b2b/b2b-consumer-asset-bid-5.json',
        ],
        [
            'slug' => 'b2b-consumer-personal-bid-5',
            'description' => 'B2B full application for consumer personal bid loans with app owner info in sidebar.',
            'config' => 'b2b/b2b-consumer-personal-bid-5.json',
        ],
        // FLX-7276 Lender Flow Theme Support
        /*
        [
            'slug' => 'flow-theme-test',
            'description' => 'B2C full application for consumer asset loans test flow for theme support.',
            'config' => 'test/flow-theme-test.json',
        ],
        [
            'slug' => 'b2b-consumer-asset-7-lender-now-finance-1',
            'description' => 'B2B full application for consumer asset loans sub flow 1 for now finance lender w/ theme support.',
            'config' => 'b2b/b2b-consumer-asset-7-lender-now-finance-1.json',
        ],
        [
            'slug' => 'b2b-consumer-asset-7-lender-now-finance-2',
            'description' => 'B2B full application for consumer asset loans sub flow 2 for now finance lender w/ theme support.',
            'config' => 'b2b/b2b-consumer-asset-7-lender-now-finance-2.json',
        ],
        [
            'slug' => 'b2b-consumer-asset-7-lender-plenti-1',
            'description' => 'B2B full application for consumer asset loans sub flow 1 for plenti lender w/ theme support.',
            'config' => 'b2b/b2b-consumer-asset-7-lender-plenti-1.json',
        ],
        */
        [
            'slug' => 'b2b-consumer-asset-7',
            'description' => 'B2B full application for consumer asset loans parent flow w/ theme support.',
            'config' => 'b2b/b2b-consumer-asset-7.json',
        ],
        [
            'slug' => 'b2b-consumer-personal-7',
            'description' => 'B2B full application for consumer personal loans parent flow w/ theme support.',
            'config' => 'b2b/b2b-consumer-personal-7.json',
        ],
        [
            'slug' => 'lender-submission-plenti-1',
            'description' => 'Lender submission flows for plenti lender w/ theme support.',
            'config' => 'common/lender-submission-plenti-1.json',
        ],
        [
            'slug' => 'lender-submission-now-finance-1',
            'description' => 'Lender submission flows for now-finance lender w/ theme support.',
            'config' => 'common/lender-submission-now-finance-1.json',
        ],
        [
            'slug' => 'lender-submission-society-one-1',
            'description' => 'Lender submission flows for society-one lender w/ theme support.',
            'config' => 'common/lender-submission-society-one-1.json',
        ],

        // lender submission 2 flows
        [
            'slug' => 'lender-submission-plenti-2',
            'description' => 'Flow Lender submission flows for plenti lender w/ theme support and fewer steps than the original. Originally created for Medezi.',
            'config' => 'common/lender-submission-plenti-2.json',
        ],
        [
            'slug' => 'lender-submission-now-finance-2',
            'description' => 'Lender submission flows for now-finance lender w/ theme support and fewer steps than the original. Originally created for Medezi.',
            'config' => 'common/lender-submission-now-finance-2.json',
        ],
        [
            'slug' => 'lender-submission-society-one-2',
            'description' => 'Lender submission flows for society-one lender w/ theme support and fewer steps than the original. Originally created for Medezi.',
            'config' => 'common/lender-submission-society-one-2.json',
        ],

        // lender submission 3 flows
        [
            'slug' => 'lender-submission-plenti-3',
            'description' => 'Lender submission flows for plenti lender w/ theme support. Added states on last step',
            'config' => 'common/lender-submission-plenti-3.json',
        ],
        [
            'slug' => 'lender-submission-now-finance-3',
            'description' => 'Lender submission flows for now-finance lender w/ theme support. Added states on last step',
            'config' => 'common/lender-submission-now-finance-3.json',
        ],
        [
            'slug' => 'lender-submission-now-finance-4',
            'description' => 'Lender submission flows for now-finance lender w/ theme support. Added states on last step',
            'config' => 'common/lender-submission-now-finance-4.json',
        ],
        [
            'slug' => 'lender-submission-society-one-3',
            'description' => 'Lender submission flows for society-one lender w/ theme support. Added states on last step',
            'config' => 'common/lender-submission-society-one-3.json',
        ],
        [
            'slug' => 'lender-submission-pepper-1',
            'description' => 'Lender submission flows for pepper lender',
            'config' => 'common/lender-submission-pepper-1.json',
        ],
        [
            'slug' => 'lender-submission-pepper-2',
            'description' => 'Lender submission flows for pepper lender. More added steps',
            'config' => 'common/lender-submission-pepper-2.json',
        ],
        [
            'slug' => 'lender-submission-pepper-3',
            'description' => 'Lender submission flows for pepper lender. Added listener to Button2',
            'config' => 'common/lender-submission-pepper-3.json',
        ],
        [
            'slug' => 'lender-submission-pepper-4',
            'description' => 'Lender submission flows for pepper lender. Added listener to Button2',
            'config' => 'common/lender-submission-pepper-4.json',
        ],
        [
            'slug' => 'lender-submission-pepper-5',
            'description' => 'Lender submission flows for pepper lender. Added listener to Button2',
            'config' => 'common/lender-submission-pepper-5.json',
        ],
        [
            'slug' => 'lender-submission-morris-1',
            'description' => 'Lender submission flows for morris lender',
            'config' => 'common/lender-submission-morris-1.json',
        ],
        [
            'slug' => 'lender-submission-wisr-1',
            'description' => 'Lender submission flows for wisr lender',
            'config' => 'common/lender-submission-wisr-1.json',
        ],
        [
            'slug' => 'lender-submission-wisr-2',
            'description' => 'Lender submission flows for wisr lender',
            'config' => 'common/lender-submission-wisr-2.json',
        ],
        [
            'slug' => 'lender-submission-money-place-1',
            'description' => 'Lender submission flows for money place lender',
            'config' => 'common/lender-submission-money-place-1.json',
        ],
        [
            'slug' => 'lender-submission-money-place-2',
            'description' => 'Lender submission flows for money place lender',
            'config' => 'common/lender-submission-money-place-2.json',
        ],
        [
            'slug' => 'lender-submission-money-place-3',
            'description' => 'Lender submission flows for money place lender',
            'config' => 'common/lender-submission-money-place-3.json',
        ],
        [
            'slug' => 'lender-submission-pepper-commercial-1',
            'description' => 'Lender submission flows for Pepper Commercial lender',
            'config' => 'common/lender-submission-pepper-commercial-1.json',
        ],
        [
            'slug' => 'lender-submission-money-3-1',
            'description' => 'Lender submission flows for money lender',
            'config' => 'common/lender-submission-money-3-1.json',
        ],
        [
            'slug' => 'lender-submission-finance-one-1',
            'description' => 'Lender submission flows for Finance One lender',
            'config' => 'common/lender-submission-finance-one-1.json',
        ],
        [
            'slug' => 'lender-submission-macquarie-1',
            'description' => 'Lender submission flows for Macquarie lender',
            'config' => 'common/lender-submission-macquarie-1.json',
        ],
        [
            'slug' => 'lender-submission-westpac-1',
            'description' => 'Lender submission flows for Westpac lender',
            'config' => 'common/lender-submission-westpac-1.json',
        ],
        [
            'slug' => 'lender-submission-capital-1',
            'description' => 'Lender submission flows for Capital lender',
            'config' => 'common/lender-submission-capital-1.json',
        ],
        [
            'slug' => 'lender-submission-westpac-2',
            'description' => 'Lender submission flows for Westpac lender',
            'config' => 'common/lender-submission-westpac-2.json',
        ],
        [
            'slug' => 'lender-submission-capital-2',
            'description' => 'Lender submission flows for Capital lender',
            'config' => 'common/lender-submission-capital-2.json',
        ],
        [
            'slug' => 'lender-submission-macquarie-2',
            'description' => 'Lender submission flows for Macquarie lender',
            'config' => 'common/lender-submission-macquarie-2.json',
        ],

        // version 5 flows
        [
            'slug' => 'b2c-consumer-asset-5',
            'description' => 'B2C full application for consumer asset loans.',
            'config' => 'b2c/b2c-consumer-asset-5.json',
        ],
        [
            'slug' => 'b2c-consumer-asset-5-people-1',
            'description' => 'B2C full application for consumer asset loans people sub flow.',
            'config' => 'b2c/b2c-consumer-asset-5-people-1.json',
        ],
        [
            'slug' => 'b2c-consumer-asset-5-finances-1',
            'description' => 'B2C full application for consumer asset loans finances sub flow.',
            'config' => 'b2c/b2c-consumer-asset-5-finances-1.json',
        ],

        // version 6 flows
        [
            'slug' => 'b2c-consumer-asset-6',
            'description' => 'B2C full application for consumer asset loans.',
            'config' => 'b2c/b2c-consumer-asset-6.json',
        ],
        [
            'slug' => 'b2c-consumer-asset-6-people-1',
            'description' => 'B2C full application for consumer asset loans people sub flow.',
            'config' => 'b2c/b2c-consumer-asset-6-people-1.json',
        ],
        [
            'slug' => 'b2c-consumer-asset-6-finances-1',
            'description' => 'B2C full application for consumer asset loans finances sub flow.',
            'config' => 'b2c/b2c-consumer-asset-6-finances-1.json',
        ],
        [
            'slug' => 'b2c-consumer-personal-6',
            'description' => 'B2C full application for consumer asset loans finances sub flow.',
            'config' => 'b2c/b2c-consumer-personal-6.json',
        ],

        [
            'slug' => 'b2c-consumer-personal-6-finances-1',
            'description' => 'B2C full application for consumer asset loans finances sub flow.',
            'config' => 'b2c/b2c-consumer-personal-6-finances-1.json',
        ],
        [
            'slug' => 'b2c-consumer-personal-6-people-1',
            'description' => 'B2C full application for consumer asset loans finances sub flow.',
            'config' => 'b2c/b2c-consumer-personal-6-people-1.json',
        ],
        [
            'slug' => 'b2c-consumer-1',
            'description' => 'B2C full application for consumer asset loans.',
            'config' => 'b2c/b2c-consumer-1.json',
        ],
        [
            'slug' => 'b2c-consumer-1-people-1',
            'description' => 'B2C full application for consumer asset loans people sub flow.',
            'config' => 'b2c/b2c-consumer-1-people-1.json',
        ],
        [
            'slug' => 'b2c-consumer-1-finances-1',
            'description' => 'B2C full application for consumer asset loans finances sub flow.',
            'config' => 'b2c/b2c-consumer-1-finances-1.json',
        ],
        [
            'slug' => 'b2c-consumer-1-finances-2',
            'description' => 'B2C full application for consumer asset loans finances sub flow v2.',
            'config' => 'b2c/b2c-consumer-1-finances-2.json',
        ],

        // version 7 flow
        [
            'slug' => 'b2c-consumer-personal-7',
            'description' => 'B2C full application for consumer personal loans.',
            'config' => 'b2c/b2c-consumer-personal-7.json',
        ],

        [
            'slug' => 'b2c-consumer-personal-7-finances-1',
            'description' => 'B2C full application for consumer personal loans finances sub flow.',
            'config' => 'b2c/b2c-consumer-personal-7-finances-1.json',
        ],

        [
            'slug' => 'b2c-consumer-personal-7-people-1',
            'description' => 'B2C full application for consumer personal loans finances sub flow.',
            'config' => 'b2c/b2c-consumer-personal-7-people-1.json',
        ],

        // test

        [
            'slug' => 'test-multiple-listeners-in-settings',
            'description' => 'Test seeder to test support for many events on 1 component (block) settings',
            'config' => 'test/test-multiple-listeners-in-settings.json',
        ],

        [
            'slug' => 'b2c-consumer-personal-5',
            'description' => 'B2C full application for consumer asset loans finances sub flow. Demo',
            'config' => 'b2c/b2c-consumer-personal-5.json',
        ],

        [
            'slug' => 'b2c-consumer-personal-5-finances-1',
            'description' => 'B2C full application for consumer asset loans finances sub flow. Demo',
            'config' => 'b2c/b2c-consumer-personal-5-finances-1.json',
        ],

        [
            'slug' => 'b2c-consumer-personal-5-people-1',
            'description' => 'B2C full application for consumer asset loans finances sub flow. Demo',
            'config' => 'b2c/b2c-consumer-personal-5-people-1.json',
        ],

        // Assister View
        [
            'slug' => 'assister-view-consumer-asset',
            'description' => 'B2B full application for consumer asset loans. Assister View Flow',
            'config' => 'assister/assister-view-consumer-asset.json',
        ],

        [
            'slug' => 'assister-view-consumer-personal',
            'description' => 'B2C full application for consumer asset loans finances sub flow. Assister View Flow',
            'config' => 'assister/assister-view-consumer-personal.json',
        ],

        [
            'slug' => 'assister-view-commercial-asset',
            'description' => 'B2B full application for commercial asset loans. Assister View Flow',
            'config' => 'assister/assister-view-commercial-asset.json',
        ],

        [
            'slug' => 'assister-view-commercial-funding',
            'description' => 'B2B full application for commercial business funding loans. Assister View Flow',
            'config' => 'assister/assister-view-commercial-funding.json',
        ],

        [
            'slug' => 'assister-view-commercial-individual-asset',
            'description' => 'B2B full application for commercial asset loans where primary applicant is an individual (e.g. Sole Trader or PAYG Chattel Mortgage). Assister View Flow',
            'config' => 'assister/assister-view-commercial-individual-asset.json',
        ],

        [
            'slug' => 'assister-view-commercial-individual-funding',
            'description' => 'B2B full application for commercial business funding loans where primary applicant is an individual (e.g. Sole Trader or PAYG Chattel Mortgage). Assister View Flow',
            'config' => 'assister/assister-view-commercial-individual-funding.json',
        ],

        [
            'slug' => 'assister-view-consumer-personal-bid',
            'description' => 'B2B full application for consumer personal loans (BID). Assister View Flow',
            'config' => 'assister/assister-view-consumer-personal-bid.json',
        ],

        [
            'slug' => 'assister-view-consumer-asset-bid',
            'description' => 'B2B full application for consumer asset loans (BID). Assister View Flow',
            'config' => 'assister/assister-view-consumer-asset-bid.json',
        ],

        [
            'slug' => 'assister-view-consumer-personal-bid-1',
            'description' => 'B2B full application for consumer personal loans (BID). Assister View Flow',
            'config' => 'assister/assister-view-consumer-personal-bid-1.json',
        ],

        [
            'slug' => 'assister-view-consumer-asset-bid-1',
            'description' => 'B2B full application for consumer asset loans (BID). Assister View Flow',
            'config' => 'assister/assister-view-consumer-asset-bid-1.json',
        ],

        // Assister Edit
        [
            'slug' => 'assister-edit-consumer-asset',
            'description' => 'B2B full application for consumer asset loans. Assister Edit Flow',
            'config' => 'assister/assister-edit-consumer-asset.json',
        ],

        [
            'slug' => 'assister-edit-consumer-personal',
            'description' => 'B2C full application for consumer asset loans finances sub flow. Assister Edit Flow',
            'config' => 'assister/assister-edit-consumer-personal.json',
        ],

        [
            'slug' => 'assister-edit-commercial-asset',
            'description' => 'B2B full application for commercial asset loans. Assister Edit Flow',
            'config' => 'assister/assister-edit-commercial-asset.json',
        ],

        [
            'slug' => 'assister-edit-commercial-funding',
            'description' => 'B2B full application for commercial business funding loans. Assister Edit Flow',
            'config' => 'assister/assister-edit-commercial-funding.json',
        ],

        [
            'slug' => 'assister-edit-commercial-individual-asset',
            'description' => 'B2B full application for commercial asset loans where primary applicant is an individual (e.g. Sole Trader or PAYG Chattel Mortgage). Assister Edit Flow',
            'config' => 'assister/assister-edit-commercial-individual-asset.json',
        ],

        [
            'slug' => 'assister-edit-commercial-individual-asset-2',
            'description' => 'B2B full application for commercial asset loans where primary applicant is an individual (e.g. Sole Trader or PAYG Chattel Mortgage). Assister Edit Flow',
            'config' => 'assister/assister-edit-commercial-individual-asset-2.json',
        ],

        [
            'slug' => 'assister-edit-commercial-individual-asset-3',
            'description' => 'B2B full application for commercial asset loans where primary applicant is an individual (e.g. Sole Trader or PAYG Chattel Mortgage). Assister Edit Flow',
            'config' => 'assister/assister-edit-commercial-individual-asset-3.json',
        ],

        [
            'slug' => 'assister-edit-commercial-individual-funding',
            'description' => 'B2B full application for commercial business funding loans where primary applicant is an individual (e.g. Sole Trader or PAYG Chattel Mortgage). Assister Edit Flow',
            'config' => 'assister/assister-edit-commercial-individual-funding.json',
        ],

        [
            'slug' => 'assister-edit-consumer-personal-bid',
            'description' => 'B2B full application for consumer personal loans (BID). Assister Edit Flow',
            'config' => 'assister/assister-edit-consumer-personal-bid.json',
        ],

        [
            'slug' => 'assister-edit-consumer-asset-bid',
            'description' => 'B2B full application for consumer asset loans (BID). Assister Edit Flow',
            'config' => 'assister/assister-edit-consumer-asset-bid.json',
        ],

        [
            'slug' => 'assister-edit-consumer-personal-bid-1',
            'description' => 'B2B full application for consumer personal loans (BID). Assister Edit Flow',
            'config' => 'assister/assister-edit-consumer-personal-bid-1.json',
        ],

        [
            'slug' => 'assister-edit-consumer-asset-bid-1',
            'description' => 'B2B full application for consumer asset loans (BID). Assister Edit Flow',
            'config' => 'assister/assister-edit-consumer-asset-bid-1.json',
        ],

        // B2B View Flows
        [
            'slug' => 'b2b-view-consumer-asset',
            'description' => 'B2B full application for consumer asset loans. MyApps Version',
            'config' => 'b2b/b2b-view-consumer-asset.json',
        ],
        [
            'slug' => 'b2b-view-consumer-personal',
            'description' => 'B2B full application for consumer personal loans. MyApps Version',
            'config' => 'b2b/b2b-view-consumer-personal.json',
        ],
        [
            'slug' => 'b2b-view-commercial-asset',
            'description' => 'B2B full application for commercial asset loans. MyApps Version',
            'config' => 'b2b/b2b-view-commercial-asset.json',
        ],
        [
            'slug' => 'b2b-view-commercial-funding',
            'description' => 'B2B full application for commercial business funding loans. MyApps Version',
            'config' => 'b2b/b2b-view-commercial-funding.json',
        ],
        [
            'slug' => 'b2b-view-commercial-individual-asset',
            'description' => 'B2B full application for commercial asset loans where primary applicant is an individual (e.g. Sole Trader or PAYG Chattel Mortgage). MyApps Version',
            'config' => 'b2b/b2b-view-commercial-individual-asset.json',
        ],
        [
            'slug' => 'b2b-view-commercial-individual-funding',
            'description' => 'B2B full application for commercial business funding loans where primary applicant is an individual (e.g. Sole Trader or PAYG Chattel Mortgage). MyApps Version',
            'config' => 'b2b/b2b-view-commercial-individual-funding.json',
        ],
        [
            'slug' => 'b2b-view-consumer-personal-bid',
            'description' => 'B2B full application for consumer personal loans (BID). MyApps Version',
            'config' => 'b2b/b2b-view-consumer-personal-bid.json',
        ],
        [
            'slug' => 'b2b-view-consumer-asset-bid',
            'description' => 'B2B full application for consumer asset loans (BID). MyApps Version',
            'config' => 'b2b/b2b-view-consumer-asset-bid.json',
        ],

        // B2B Edit Flows
        [
            'slug' => 'b2b-edit-consumer-asset',
            'description' => 'B2B full application for consumer asset loans. MyApps Version',
            'config' => 'b2b/b2b-edit-consumer-asset.json',
        ],
        [
            'slug' => 'b2b-edit-consumer-personal',
            'description' => 'B2B full application for consumer personal loans. MyApps Version',
            'config' => 'b2b/b2b-edit-consumer-personal.json',
        ],
        [
            'slug' => 'b2b-edit-commercial-asset',
            'description' => 'B2B full application for commercial asset loans. MyApps Version',
            'config' => 'b2b/b2b-edit-commercial-asset.json',
        ],
        [
            'slug' => 'b2b-edit-commercial-funding',
            'description' => 'B2B full application for commercial business funding loans. MyApps Version',
            'config' => 'b2b/b2b-edit-commercial-funding.json',
        ],
        [
            'slug' => 'b2b-edit-commercial-individual-asset',
            'description' => 'B2B full application for commercial asset loans where primary applicant is an individual (e.g. Sole Trader or PAYG Chattel Mortgage). MyApps Version',
            'config' => 'b2b/b2b-edit-commercial-individual-asset.json',
        ],
        [
            'slug' => 'b2b-edit-commercial-individual-funding',
            'description' => 'B2B full application for commercial business funding loans where primary applicant is an individual (e.g. Sole Trader or PAYG Chattel Mortgage). MyApps Version',
            'config' => 'b2b/b2b-edit-commercial-individual-funding.json',
        ],
        [
            'slug' => 'b2b-edit-consumer-personal-bid',
            'description' => 'B2B full application for consumer personal loans (BID). MyApps Version',
            'config' => 'b2b/b2b-edit-consumer-personal-bid.json',
        ],
        [
            'slug' => 'b2b-edit-consumer-asset-bid',
            'description' => 'B2B full application for consumer asset loans (BID). MyApps Version',
            'config' => 'b2b/b2b-edit-consumer-asset-bid.json',
        ],

        // B2B Flows Hybrid Version
        [
            'slug' => 'b2b-consumer-asset-bid-8',
            'description' => 'B2B full application for consumer asset bid loans with app owner info in sidebar. Updates for Lender Submission from BID Flows relating to Hybrid/Co-pilot',
            'config' => 'b2b/b2b-consumer-asset-bid-8.json',
        ],
        [
            'slug' => 'b2b-consumer-personal-bid-8',
            'description' => 'B2B full application for consumer personal bid loans. Updates for Lender Submission from BID Flows relating to Hybrid/Co-pilot',
            'config' => 'b2b/b2b-consumer-personal-bid-8.json',
        ],
        [
            'slug' => 'b2b-commercial-individual-asset-8',
            'description' => 'B2B full application for commercial individual asset loans with app owner info in sidebar. Updates for Lender Submission from BID Flows relating to Hybrid/Co-pilot',
            'config' => 'b2b/b2b-commercial-individual-asset-8.json',
        ],
        [
            'slug' => 'b2b-commercial-individual-asset-9',
            'description' => 'B2B full application for commercial individual asset loans with app owner info in sidebar. Updates for Lender Submission from BID Flows relating to Hybrid/Co-pilot',
            'config' => 'b2b/b2b-commercial-individual-asset-9.json',
        ],
        [
            'slug' => 'b2b-commercial-asset-8',
            'description' => 'B2B full application for commercial asset loans with app owner info in sidebar. Updates for Lender Submission from BID Flows relating to Hybrid/Co-pilot',
            'config' => 'b2b/b2b-commercial-asset-8.json',
        ],
        [
            'slug' => 'b2b-consumer-personal-8',
            'description' => 'B2B full application for consumer personal loans with app owner info in sidebar. Updates for Lender Submission from BID Flows relating to Hybrid/Co-pilot',
            'config' => 'b2b/b2b-consumer-personal-8.json',
        ],
        [
            'slug' => 'b2b-consumer-asset-8',
            'description' => 'B2B full application for consumer asset loans with app owner info in sidebar. Updates for Lender Submission from BID Flows relating to Hybrid/Co-pilot',
            'config' => 'b2b/b2b-consumer-asset-8.json',
        ],
        [
            'slug' => 'b2b-consumer-personal-9',
            'description' => 'B2B full application for consumer personal loans with app owner info in sidebar. Updates for Lender Submission from BID Flows relating to Hybrid/Co-pilot',
            'config' => 'b2b/b2b-consumer-personal-9.json',
        ],
        [
            'slug' => 'b2b-consumer-asset-9',
            'description' => 'B2B full application for consumer asset loans with app owner info in sidebar. Updates for Lender Submission from BID Flows relating to Hybrid/Co-pilot',
            'config' => 'b2b/b2b-consumer-asset-9.json',
        ],
        [
            'slug' => 'b2b-commercial-individual-funding-8',
            'description' => 'B2B full application for commercial individual funding loans with app owner info in sidebar. Updates for Lender Submission from BID Flows relating to Hybrid/Co-pilot',
            'config' => 'b2b/b2b-commercial-individual-funding-8.json',
        ],
        [
            'slug' => 'b2b-commercial-funding-8',
            'description' => 'B2B full application for commercial funding loans with app owner info in sidebar.',
            'config' => 'b2b/b2b-commercial-funding-8.json',
        ],

        // lender submission 3 flows
        // this flow was added as part of a refactoring after NC was corrected url parsing logic
        // and the Button2 update that made this button's method and aruguments dynamic done in this PR
        // https://bitbucket.org/pgadevs/dat/pull-requests/148/flx-8633-lender-flows
        // branch: FLX-8633-lender-flows
        // BUT this may not work with some of the work Paul and Felix have done on in this PR
        // PR https://bitbucket.org/pgadevs/dat/pull-requests/144/flx-8568-lender-submission-flows
        // branch: FLX-8568-lender-submission-flows
        // I have merged that branch in, I will now work through as a finished feature branch and make any
        // further corrections, if needed.
        // In short, we wont use my version of the lender-submission-society-one-3 flow, but I am leaving it here
        // commented out for context, and possibly somethign I will past code from and from Paul and Felxix' version
        // of the -3 lender flows into a resovled -4 lender flow set. Once all inconcisistencies are resolved,
        // I will come back and clean this up.
        // For now, my version of the flow has been renamed to "lender-submission-society-one-3-rename-for-merge-conflict-prevention"
        // and is no longer being seeded (although NC will have the functionality for the string parsing and dynamic Button2 component)
        // anyway, as mentioned, I'll clean this all up when I have resovled the 2 contributions (bother have now been merged into this branch (my-apps-p2-epic))
        // [
        //     'slug' => 'lender-submission-society-one-3',
        //     'description' => 'Lender submission flows for society-one lender. Navigation agnostic to user type (supports sequences originating from assister, b2b, or any b2c flows).',
        //     'config' => 'common/lender-submission-society-one-3.json',
        // ],

        // FLX-7138
        // [
        //     'slug' => 'b2c-consumer-asset-5-person-1',
        //     'description' => 'B2C full application for consumer asset loans person 1 w/ parent flow.',
        //     'config' => 'b2c/b2c-consumer-asset-5-person-1.json',
        //     'parent-flow-id' => '',
        // ],
    ];
}
