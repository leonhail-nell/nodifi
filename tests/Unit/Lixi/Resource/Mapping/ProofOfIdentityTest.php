<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\ProofOfIdentity;
use Illuminate\Support\Arr;
use Illuminate\Testing\Assert;
use Tests\Unit\Lixi\Resource\Mapping;

class ProofOfIdentityTest extends Mapping
{
    /** @test */
    public function it_identifies_a_drivers_licence(): void
    {
        $proof = new ProofOfIdentity($this->fixture('drivers-licence'));

        $this->assertTrue($proof->isAustralianDriversLicence());
        $this->assertTrue($proof->stateOfIssue()->isSA());

        Assert::assertArraySubset([
            'drivers_licence_number' => 'BT12234',
            'drivers_licence_state' => 'South Australia',
            'drivers_licence_card_number' => null,
            'drivers_licence_expiry' => '2023-11-03',
        ], $proof->toNodifi());
    }

    /** @test */
    public function it_identifies_a_drivers_licence_by_document_type(): void
    {
        $proof = new ProofOfIdentity($this->fixture('drivers-licence-by-document-type'));

        $this->assertTrue($proof->isAustralianDriversLicence());
        $this->assertTrue($proof->stateOfIssue()->isSA());

        Assert::assertArraySubset([
            'drivers_licence_number' => 'BT12234',
            'drivers_licence_state' => 'South Australia',
            'drivers_licence_card_number' => null,
            'drivers_licence_expiry' => '2023-11-03',
        ], $proof->toNodifi());
    }

    /** @test */
    public function it_identifies_a_passport(): void
    {
        $proof = new ProofOfIdentity($this->fixture('passport'));

        $this->assertTrue($proof->isPassport());
        $this->assertTrue($proof->stateOfIssue()->isVIC());

        Assert::assertArraySubset([
            'passport_number' => '987665',
            'passport_expiry' => '2022-09-07',
            'passport_issue_date' => '2015-05-21',
            'passport_country_of_issue' => 'Australia',
        ], $proof->toNodifi());
    }

    /** @test */
    public function it_identifies_a_passport_by_document_type(): void
    {
        $proof = new ProofOfIdentity($this->fixture('passport-by-document-type'));

        $this->assertTrue($proof->isPassport());
        $this->assertTrue($proof->stateOfIssue()->isVIC());

        Assert::assertArraySubset([
            'passport_number' => '987665',
            'passport_expiry' => '2022-09-07',
            'passport_issue_date' => '2015-05-21',
            'passport_country_of_issue' => 'Australia',
        ], $proof->toNodifi());
    }

    /** @test */
    public function it_identifies_a_medicare_card(): void
    {
        $proof = new ProofOfIdentity($this->fixture('medicare-card'));

        $this->assertTrue($proof->isMedicare());

        Assert::assertArraySubset([
            'medicare_number' => '12345678 1',
            'medicare_expiry' => '2022-09-07',
        ], $proof->toNodifi());
    }

    /** @test */
    public function it_identifies_a_medicare_card_without_individual_reference_number(): void
    {
        $fixture = tap($this->fixture('medicare-card'), function (&$fixture) {
            Arr::forget($fixture, 'MedicareCard.@IndividualReferenceNumber');
        });

        $proof = new ProofOfIdentity($fixture);

        $this->assertTrue($proof->isMedicare());

        Assert::assertArraySubset([
            'medicare_number' => '12345678',
            'medicare_expiry' => '2022-09-07',
        ], $proof->toNodifi());
    }

    /** @test */
    public function it_handles_missing_drivers_licence_expiry(): void
    {
        $proof = new ProofOfIdentity([
            '@DocumentType' => 'Other',
            '@OtherDescription' => 'Drivers Licence Australia',
            '@PlaceOfIssue' => 'QLD',
        ]);

        Assert::assertArraySubset([
            'drivers_licence_state' => 'Queensland',
            'drivers_licence_expiry' => null,
        ], $proof->toNodifi());
    }

    /** @test */
    public function it_handles_missing_passport_expiry(): void
    {
        $proof = new ProofOfIdentity([
            '@DocumentType' => 'Australian Passport',
        ]);

        Assert::assertArraySubset([
            'passport_expiry' => null,
        ], $proof->toNodifi());
    }
}
