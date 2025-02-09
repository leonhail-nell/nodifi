<?php

declare(strict_types=1);

use App\Models\Application\Business;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;
use Illuminate\Support\Arr;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Lixi');

describe(CompanyApplicant::class, function () {
    it('persists external reference when present', function () {
        $applicant = new CompanyApplicant($this->fixture('lixi/company-applicant'));

        expect(Business::create($applicant->toNodifi()))
            ->external_reference->toBe('91827364');
    });

    it('omits external reference when not present', function (?string $reference) {
        $fixture = $this->fixture('lixi/company-applicant');

        Arr::set($fixture, '@CRMReferenceNumber', $reference);

        $applicant = new CompanyApplicant($fixture);

        expect(Business::create($applicant->toNodifi()))
            ->external_reference->toBeNull();
    })->with([
        'Empty' => [''],
        'Empty-ish' => ['    '],
        'Null' => [null],
    ]);
});
