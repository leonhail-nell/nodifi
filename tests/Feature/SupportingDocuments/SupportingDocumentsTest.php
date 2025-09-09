<?php

namespace Tests\Feature\SupportingDocuments;

use App\Http\Responses\SupportingDocuments;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Calculation;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

#[Group('SupportingDocuments')]
class SupportingDocumentsTest extends TenantedTestCase
{
    public static function personDocumentTypeProvider(): array
    {
        return [
            'Centrelink Statement' => ['Centrelink Statements', 'bank_statement', 'Centrelink Statements', 'centrelink_statement'],
            'Bank Statement' => ['Bank Statements', 'bank_statement', 'Bank Statements', 'bank_statement'],
            'Drivers Licence' => ['Drivers Licence', 'proof_of_identity', 'Drivers Licence', 'drivers_licence'],
            'Medicare Card' => ['Medicare Card', 'proof_of_identity', 'Medicare Card', 'medicare_card'],
            'Passport' => ['Passport', 'proof_of_identity', 'Passport', 'passport'],
            'Vevo Visa Documentation' => ['Vevo Visa Documentation', 'proof_of_identity', 'Vevo Visa Documentation', 'vevo_visa_documentation'],
            'PAYG Payslip' => ['PAYG Payslip', 'proof_of_income', 'PAYG Payslip', 'payg_payslip'],
            'Rental Income' => ['Rental Income Statement', 'proof_of_income', 'Rental Income Statement', 'rental_income_statement'],
            'Individual Tax Return' => ['Individual Tax Return', 'proof_of_income', 'Individual Tax Return', 'individual_tax_return'],
            'Notice Of Assessment' => ['Notice of Assessment', 'proof_of_income', 'Notice of Assessment', 'notice_of_assessment'],
            'Certified Trust Deed' => ['Certified Trust Deed', 'proof_of_income', 'Certified Trust Deed', 'certified_trust_deed'],
        ];
    }

    public static function assetDocumentTypeProvider(): array
    {
        return [
            'Rates notice' => ['Council Rates Notice', 'proof_of_property', 'Council Rates Notice', 'council_rates_notice'],
        ];
    }

    public static function applicationDocumentTypeProvider(): array
    {
        return [
            'Other Documents' => ['Other Documents', 'other_documents', 'Other Documents', 'other_document'],
        ];
    }

    #[DataProvider('personDocumentTypeProvider')]
    #[Test]
    public function it_omits_person_requirement_types_when_not_required(
        string $documentGroup,
        string $documentPrefix,
        string $documentCategory,
        string $documentType,
    ): void {
        $person = Person::factory()->withoutDriversLicence()->withoutMedicare()->withoutPassport()
            ->for(Application::factory()->has(Loan::factory()))
            ->create();

        $documents = new SupportingDocuments($person->application);

        $this->assertArrayNotHasKey(
            $documentGroup,
            $documents->toResponse(request())->getData(assoc: true)['data']["person_{$person->id}"]['requirements']
        );
    }

    #[DataProvider('assetDocumentTypeProvider')]
    #[Test]
    public function it_omits_asset_requirement_types_when_not_required(
        string $documentGroup,
        string $documentPrefix,
        string $documentCategory,
        string $documentType,
    ): void {
        $person = Person::factory()->withoutDriversLicence()->withoutMedicare()->withoutPassport()
            ->for(
                Application::factory()
                    ->has(Loan::factory())
                    ->has(Asset::factory()->bus())
            )
            ->create();

        $documents = new SupportingDocuments($person->application);
        $asset = $person->application->assets->first();

        $this->assertArrayNotHasKey(
            $documentGroup,
            $documents->toResponse(request())->getData(assoc: true)['data']["asset_{$asset->id}"]['requirements']
        );
    }

    #[DataProvider('personDocumentTypeProvider')]
    #[Test]
    public function it_returns_existing_person_paths_when_present(
        string $documentGroup,
        string $documentPrefix,
        string $documentCategory,
        string $documentType,
    ): void {
        Storage::fake();

        $person = Person::factory()
            ->withDriversLicence()
            ->withMedicare()
            ->withPassport()
            ->withPaygIncome()
            ->withCentrelinkIncome()
            ->withRentalIncome()
            ->withSelfEmployedOtherIncome()
            ->otherCitizenship()
            ->primaryPerson()
            ->applicant()
            ->has(Asset::factory()->ownerOccupied())
            ->for(
                Application::factory()
                    ->has(Loan::factory()->consumerIndividual()->unsecured())
                    ->has(Calculation::factory()->commercialTrustIndividualTrustee())
            )
            ->create();

        Storage::putFileAs(
            "files/{$person->application->guid}",
            UploadedFile::fake()->create('applicant_Original file.pdf'),
            $uploaded = "person_{$person->id}_{$documentPrefix}_{$documentType}_applicant_original_file.pdf"
        );

        $documents = new SupportingDocuments($person->application);

        $this->assertTrue(in_array(
            $uploaded,
            $documents->toResponse(request())->getData(assoc: true)['data']["person_{$person->id}"]['requirements'][$documentCategory]['paths']
        ));
    }

    #[DataProvider('assetDocumentTypeProvider')]
    #[Test]
    public function it_returns_existing_asset_paths_when_present(
        string $documentGroup,
        string $documentPrefix,
        string $documentCategory,
        string $documentType,
    ): void {
        Storage::fake();

        $person = Person::factory()
            ->for(Application::factory()->has(Loan::factory()->unsecured())->has(Asset::factory()->ownerOccupied()))
            ->create();

        $asset = $person->application->assets->first();

        Storage::putFileAs(
            "files/{$person->application->guid}",
            UploadedFile::fake()->create('applicant_Original file.pdf'),
            $uploaded = "asset_{$asset->id}_{$documentPrefix}_{$documentType}_applicant_original_file.pdf"
        );

        $documents = new SupportingDocuments($person->application);

        $this->assertTrue(in_array(
            $uploaded,
            $documents->toResponse(request())->getData(assoc: true)['data']["asset_{$asset->id}"]['requirements'][$documentCategory]['paths']
        ));
    }

    #[DataProvider('applicationDocumentTypeProvider')]
    #[Test]
    public function it_returns_existing_application_paths_when_present(
        string $documentGroup,
        string $documentPrefix,
        string $documentCategory,
        string $documentType,
    ): void {
        Storage::fake();

        $application = Application::factory()->create();

        Storage::putFileAs(
            "files/{$application->guid}",
            UploadedFile::fake()->create('applicant_Original file.pdf'),
            $uploaded = "application_{$application->id}_{$documentPrefix}_{$documentType}_applicant_original_file.pdf"
        );

        $documents = new SupportingDocuments($application);

        $this->assertTrue(in_array(
            $uploaded,
            $documents->toResponse(request())->getData(assoc: true)['data']["application_{$application->id}"]['requirements'][$documentCategory]['paths']
        ));
    }
}
