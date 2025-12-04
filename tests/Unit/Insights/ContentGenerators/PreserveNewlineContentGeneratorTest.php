<?php

declare(strict_types=1);

use App\Insights\ContentGenerators\PreserveNewlineContentGenerator;
use App\Models\Application\InsightsKnowledgeBaseChange;
use App\Models\Application\InsightsKnowledgeBaseDocument;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    $this->generator = new PreserveNewlineContentGenerator();
});

it('formats correctly', fn (InsightsKnowledgeBaseChange $change, string $expected) => expect($this->generator->content($change))->toBe($expected)
)->with([
    'lender policy' => [
        fn () => InsightsKnowledgeBaseChange::make([
            'hash_id' => '0870c22e445bb6f555950433367641c0bf77fa21ffcd64625c320c24d7a4d203',
            'lender' => 'AMMF',
            'source' => 'Lender Policies',
            'applicant_type' => 'Consumer',
            'loan_type' => 'Secured',
            'classification' => null,
            'industry' => null,
            'name' => 'Refinance',
            'type' => 'refinance',
            'label' => null,
            'summary' => 'Considered on a case by case basis',
        ]),
        <<<'TEST'
This is a lender policy for consumer secured loans with lender AMMF for Refinance

# Details
Considered on a case by case basis
TEST
    ],
    'settlement guide' => [
        fn () => InsightsKnowledgeBaseChange::make([
            'hash_id' => '09ec1b952e041e091ffbc905465121f700980a2a436f42a37c96d4f7ea965230',
            'lender' => 'AZORA',
            'source' => 'Settlement Guides',
            'applicant_type' => '',
            'loan_type' => '',
            'classification' => null,
            'industry' => null,
            'name' => 'Certified Trust Deed?',
            'type' => 'certified-trust-deed',
            'label' => null,
            'summary' => 'Typically, won\'t require a certified copy, unless requested by Azora',
        ]),
        <<<'TEST'
This is a settlement guide for loans with lender AZORA for Certified Trust Deed?

# Details
Typically, won't require a certified copy, unless requested by Azora
TEST
    ],
    'includes the label' => [
        fn () => InsightsKnowledgeBaseChange::make([
            'hash_id' => '09ec1b952e041e091ffbc905465121f700980a2a436f42a37c96d4f7ea965230',
            'lender' => 'AZORA',
            'source' => 'Settlement Guides',
            'applicant_type' => '',
            'loan_type' => '',
            'classification' => null,
            'industry' => null,
            'name' => 'Certified Trust Deed?',
            'type' => 'certified-trust-deed',
            'label' => 'No',
            'summary' => 'Typically, won\'t require a certified copy, unless requested by Azora',
        ]),
        <<<'TEST'
This is a settlement guide for loans with lender AZORA for Certified Trust Deed?

# Summary
No

# Details
Typically, won't require a certified copy, unless requested by Azora
TEST
    ],
    'excludes the label if it is referring to expansion' => [
        fn () => InsightsKnowledgeBaseChange::make([
            'hash_id' => '09ec1b952e041e091ffbc905465121f700980a2a436f42a37c96d4f7ea965230',
            'lender' => 'AZORA',
            'source' => 'Settlement Guides',
            'applicant_type' => '',
            'loan_type' => '',
            'classification' => null,
            'industry' => null,
            'name' => 'Certified Trust Deed?',
            'type' => 'certified-trust-deed',
            'label' => 'Expand to See More',
            'summary' => 'Typically, won\'t require a certified copy, unless requested by Azora',
        ]),
        <<<'TEST'
This is a settlement guide for loans with lender AZORA for Certified Trust Deed?

# Details
Typically, won't require a certified copy, unless requested by Azora
TEST
    ],
    'supports newlines' => [
        fn () => InsightsKnowledgeBaseChange::make([
            'hash_id' => '09ec1b952e041e091ffbc905465121f700980a2a436f42a37c96d4f7ea965230',
            'lender' => 'AZORA',
            'source' => 'Settlement Guides',
            'applicant_type' => '',
            'loan_type' => '',
            'classification' => null,
            'industry' => null,
            'name' => 'Certified Trust Deed?',
            'type' => 'certified-trust-deed',
            'label' => 'Expand to See More',
            'summary' => 'Typically, won\'t require a certified copy, unless requested by Azora'.PHP_EOL.'Another line'.PHP_EOL.PHP_EOL.'And another line',
        ]),
        <<<'TEST'
This is a settlement guide for loans with lender AZORA for Certified Trust Deed?

# Details
Typically, won't require a certified copy, unless requested by Azora
Another line

And another line
TEST
    ],
]);

it('coerces empty strings in metadata to null and removes null values', function () {
    $document = InsightsKnowledgeBaseDocument::make([
        'hash_id' => '01c6ceff0ce0842035f0e69f2f4faebfec111a9e999fae0c2034e0ff923da440',
        'lender' => 'AFS',
        'source' => 'Settlement Guides',
        'applicant_type' => '',
        'loan_type' => '',
        'classification' => null,
        'industry' => null,
        'type' => 'funds-transfer-type',
        'content' => 'This is a Funds Transfer Type settlement guide for loans with lender AFS: Overnight Funds Transfer',
    ]);

    expect($this->generator->metadata($document))->toBe([
        'lender' => 'AFS',
        'source' => 'Settlement Guides',
        'type' => 'funds-transfer-type',
    ]);
});
