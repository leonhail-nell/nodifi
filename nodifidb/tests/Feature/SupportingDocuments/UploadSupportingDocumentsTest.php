<?php

namespace Tests\Feature\SupportingDocuments;

use App\Models\Application\Application;
use App\SupportingDocuments\Actions\UploadSupportingDocuments;
use App\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TenantedTestCase;

class UploadSupportingDocumentsTest extends TenantedTestCase
{
    protected Application $application;

    protected function setUp(): void
    {
        parent::setUp();

        $this->application = Application::factory()->owned()->consumerIndividual()->create();

        Storage::fake();
    }

    /** @test */
    public function it_will_not_upload_documents_for_an_unauthorised_user()
    {
        $this->expectException(HttpException::class);

        (new UploadSupportingDocuments(User::factory()->create()))($this->application);
    }

    /** @test */
    public function it_will_upload_documents_for_an_authorised_user()
    {
        $person = $this->application->people->first();

        //'Jane Smith - Proof of Identity - drivers_licence.jpg'
        //'Jane Smith - Proof of Identity - medicare.jpg'
        //'Jane Smith - Proof of Identity - passport.jpg'
        //'Jane Smith - Proof of Income - payslips.jpg'

        Storage::putFileAs(
            $this->application->file_path,
            UploadedFile::fake()->create('drivers_licence.jpg'),
            "person_{$person->id}_proof_of_identity_drivers_licence.jpg",
        );
        Storage::putFileAs(
            $this->application->file_path,
            UploadedFile::fake()->create('medicare.jpg'),
            "person_{$person->id}_proof_of_identity_medicare.jpg",
        );
        Storage::putFileAs(
            $this->application->file_path,
            UploadedFile::fake()->create('passport.jpg'),
            "person_{$person->id}_proof_of_identity_passport.jpg",
        );
        Storage::putFileAs(
            $this->application->file_path,
            UploadedFile::fake()->create('payslips.jpg'),
            "person_{$person->id}_proof_of_income_payslips.jpg",
        );

        (new UploadSupportingDocuments($this->application->owner))($this->application);

        Storage::assertMissing("{$this->application->file_path}/person_{$person->id}_proof_of_identity_drivers_licence.jpg");
        Storage::assertMissing("{$this->application->file_path}/person_{$person->id}_proof_of_identity_medicare.jpg");
        Storage::assertMissing("{$this->application->file_path}/person_{$person->id}_proof_of_identity_passport.jpg");
        Storage::assertMissing("{$this->application->file_path}/person_{$person->id}_proof_of_income_payslips.jpg");

        Storage::assertDirectoryEmpty($this->application->file_path);
    }
}
