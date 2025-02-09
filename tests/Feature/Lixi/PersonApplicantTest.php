<?php

declare(strict_types=1);

use App\Models\Application\Business;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;
use Illuminate\Support\Arr;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Lixi');

describe(PersonApplicant::class, function () {
    it('persists external reference when present', function () {
        $applicant = new PersonApplicant($this->fixture('lixi/person-applicant'));

        expect(Business::create($applicant->toNodifi()))
            ->external_reference->toBe('1234567');
    });

    it('omits external reference when not present', function (?string $reference) {
        $fixture = $this->fixture('lixi/person-applicant');

        Arr::set($fixture, '@CRMReferenceNumber', $reference);

        $applicant = new PersonApplicant($fixture);

        expect(Business::create($applicant->toNodifi()))
            ->external_reference->toBeNull();
    })->with([
        'Empty' => [''],
        'Empty-ish' => ['    '],
        'Null' => [null],
    ]);
});
