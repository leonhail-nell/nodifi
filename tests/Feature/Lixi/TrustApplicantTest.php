<?php

declare(strict_types=1);

use App\Models\Application\Business;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;
use Illuminate\Support\Arr;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Lixi');

describe(TrustApplicant::class, function () {
    it('persists external reference when present', function () {
        $applicant = new TrustApplicant($this->fixture('lixi/trust-applicant'));

        expect(Business::create($applicant->toNodifi()))
            ->external_reference->toBe('8273645');
    });

    it('omits external reference when not present', function (?string $reference) {
        $fixture = $this->fixture('lixi/trust-applicant');

        Arr::set($fixture, '@CRMReferenceNumber', $reference);

        $applicant = new TrustApplicant($fixture);

        expect(Business::create($applicant->toNodifi()))
            ->external_reference->toBeNull();
    })->with([
        'Empty' => [''],
        'Empty-ish' => ['    '],
        'Null' => [null],
    ]);
});
