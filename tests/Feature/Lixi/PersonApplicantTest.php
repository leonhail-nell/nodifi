<?php

declare(strict_types=1);

use App\Models\Application\Business;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\CreditHistory;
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

    it('identifies a person that was previously bankrupt', function () {
        $applicant = new PersonApplicant([
            'CreditHistory' => [
                new CreditHistory([
                    '@IsCurrent' => 'No',
                    '@Issue' => 'Arrears',
                ]),
                new CreditHistory([
                    '@Details' => 'I was a bad debtor',
                    '@IsCurrent' => 'No',
                    '@Issue' => 'Bankruptcy',
                ]),
            ],
        ]);

        expect($applicant)
            ->wasPreviouslyBankrupt()->toBeTrue()
            ->toNodifi()->toMatchArray([
                'previous_bankrupt' => 'Yes',
            ]);
    });

    it('identifies a person that was not previously bankrupt', function () {
        $applicant = new PersonApplicant([
            'CreditHistory' => [
                new CreditHistory([
                    '@IsCurrent' => 'No',
                    '@Issue' => 'Arrears',
                ]),
            ],
        ]);

        expect($applicant)
            ->wasPreviouslyBankrupt()->toBeFalse()
            ->toNodifi()->toMatchArray([
                'previous_bankrupt' => null,
            ]);
    });
});
