<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;
use Illuminate\Support\Arr;
use Illuminate\Testing\Assert;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Mapping');

describe(TrustApplicant::class, function () {
    it('correctly maps a trust applicant', function () {
        $applicant = new TrustApplicant($this->fixture('trust-applicant'));

        expect($applicant->toNodifi())->toBe([
            'kind_id' => '5-4',
            'external_reference' => '8273645',
            'abn_number' => null,
            'business_legal_name' => 'Not Trading Trust',
            'registered_business_name' => 'Trading Trust',
            'business_phone_number' => '0400000000',
        ]);
    });

    it('maps business name to legal name if trust name is missing', function () {
        $fixture = tap($this->fixture('trust-applicant'), function (&$fixture) {
            Arr::forget($fixture, '@TrustName');
        });

        $applicant = new TrustApplicant($fixture);

        Assert::assertArraySubset([
            'business_legal_name' => 'Trading Trust',
            'registered_business_name' => 'Trading Trust',
        ], $applicant->toNodifi());
    });

    it('correctly maps crm reference if present', function () {
        $applicant = new TrustApplicant($this->fixture('trust-applicant'));

        expect($applicant->toNodifi())->toMatchArray([
            'external_reference' => '8273645',
        ]);
    });

    it('correctly maps crm reference if not present', function (?string $reference) {
        $fixture = $this->fixture('trust-applicant');

        Arr::set($fixture, '@CRMReferenceNumber', $reference);

        $applicant = new TrustApplicant($fixture);

        expect($applicant->toNodifi())->toMatchArray([
            'external_reference' => null,
        ]);
    })->with([
        'Empty' => [''],
        'Empty-ish' => ['   '],
        'Null' => [null],
    ]);
});
