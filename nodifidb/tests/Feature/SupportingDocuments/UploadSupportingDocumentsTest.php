<?php

namespace Tests\Feature\SupportingDocuments;

use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Calculation;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\SupportingDocuments\Actions\UploadSupportingDocuments;
use App\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TenantedTestCase;

/**
 * @group SupportingDocuments
 */
class UploadSupportingDocumentsTest extends TenantedTestCase
{
    protected Application $application;

    protected function setUp(): void
    {
        parent::setUp();

        $this->application = Application::factory()
            ->owned()
            ->has(Loan::factory()->consumerIndividual()->unsecured())
            ->has(Calculation::factory()->commercialTrustIndividualTrustee())
            ->has(
                Person::factory()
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
            )
            ->create();

        Storage::fake();
    }

    /** @test */
    public function it_will_not_upload_documents_for_an_unauthorised_user()
    {
        $this->expectException(AuthorizationException::class);

        (new UploadSupportingDocuments(User::factory()->create()))($this->application);
    }

    /** @test */
    public function it_will_upload_documents_for_an_authorised_user()
    {
        $person = $this->application->people->first();

        Storage::putFileAs(
            $this->application->file_path,
            UploadedFile::fake()->create('drivers_licence.jpg'),
            "person_{$person->id}_proof_of_identity_drivers_licence_Uploaded drivers licence.jpg",
        );
        Storage::putFileAs(
            $this->application->file_path,
            UploadedFile::fake()->create('medicare.jpg'),
            "person_{$person->id}_proof_of_identity_medicare_card_Uploaded medicare card.jpg",
        );
        Storage::putFileAs(
            $this->application->file_path,
            UploadedFile::fake()->create('passport.jpg'),
            "person_{$person->id}_proof_of_identity_passport_Uploaded passport.jpg",
        );
        Storage::putFileAs(
            $this->application->file_path,
            UploadedFile::fake()->create('payslips.jpg'),
            "person_{$person->id}_proof_of_income_payg_payslip_Uploaded payslip.jpg",
        );

        (new UploadSupportingDocuments($this->application->owner))($this->application);

        Storage::assertMissing("{$this->application->file_path}/person_{$person->id}_proof_of_identity_drivers_licence_Uploaded drivers licence.jpg");
        Storage::assertMissing("{$this->application->file_path}/person_{$person->id}_proof_of_identity_medicare_card_Uploaded medicare card.jpg");
        Storage::assertMissing("{$this->application->file_path}/person_{$person->id}_proof_of_identity_passport_Uploaded passport.jpg");
        Storage::assertMissing("{$this->application->file_path}/person_{$person->id}_proof_of_income_payg_payslip_Uploaded payslip.jpg");

        Storage::assertDirectoryEmpty($this->application->file_path);
    }
}
