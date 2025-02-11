<?php

namespace Tests\Feature\SupportingDocuments;

use App\Box\Box;
use App\Box\DataTransferObjects\File;
use App\Events\FlowStatus\Completed;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Box as BoxModel;
use App\Models\Application\Calculation;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Models\Flex\FlowStatus;
use App\SupportingDocuments\Jobs\UploadSupportingDocuments;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

#[Group('SupportingDocuments')]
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

    #[Test]
    public function it_will_upload_documents_for_an_authorised_user(): void
    {
        $person = $this->application->people->first();

        $this->application->box()->save(
            BoxModel::factory()->make([
                'b2c_folder' => 123,
            ])
        );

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
        Storage::putFileAs(
            $this->application->file_path,
            UploadedFile::fake()->create('payslips.jpg'),
            "application_{$this->application->id}_other_documents_other_document_Uploaded other document.jpg",
        );

        $this->mock(Box::class, function (MockInterface $mock) use ($person) {
            $mock->shouldReceive('uploadFromStorage')->with(
                "{$this->application->file_path}/person_{$person->id}_proof_of_identity_drivers_licence_Uploaded drivers licence.jpg",
                123,
                null,
                'Drivers Licence - Jane Smith - Uploaded drivers licence.jpg',
            )->andReturn(new File(['id' => '1', 'name' => 'Drivers Licence - Jane Smith - Uploaded drivers licence.jpg']));

            $mock->expects('uploadFromStorage')->with(
                "{$this->application->file_path}/person_{$person->id}_proof_of_identity_medicare_card_Uploaded medicare card.jpg",
                123,
                null,
                'Medicare Card - Jane Smith - Uploaded medicare card.jpg',
            )->andReturn(new File(['id' => '1', 'name' => 'Drivers Licence - Jane Smith - Uploaded medicare card.jpg']));

            $mock->expects('uploadFromStorage')->with(
                "{$this->application->file_path}/person_{$person->id}_proof_of_identity_passport_Uploaded passport.jpg",
                123,
                null,
                'Passport - Jane Smith - Uploaded passport.jpg',
            )->andReturn(new File(['id' => '1', 'name' => 'Drivers Licence - Jane Smith - Uploaded passport.jpg']));

            $mock->expects('uploadFromStorage')->with(
                "{$this->application->file_path}/person_{$person->id}_proof_of_income_payg_payslip_Uploaded payslip.jpg",
                123,
                null,
                'PAYG Payslip - Jane Smith - Uploaded payslip.jpg',
            )->andReturn(new File(['id' => '1', 'name' => 'PAYG Payslip - Jane Smith - Uploaded payslip.jpg']));

            $mock->expects('uploadFromStorage')->with(
                "{$this->application->file_path}/application_{$this->application->id}_other_documents_other_document_Uploaded other document.jpg",
                123,
                null,
                'Other Document - Jane Smith - Uploaded other document.jpg',
            )->andReturn(new File(['id' => '1', 'name' => 'Other Document - Jane Smith - Uploaded other document.jpg']));
        });

        UploadSupportingDocuments::dispatch($this->application);

        Storage::assertMissing("{$this->application->file_path}/person_{$person->id}_proof_of_identity_drivers_licence_Uploaded drivers licence.jpg");
        Storage::assertMissing("{$this->application->file_path}/person_{$person->id}_proof_of_identity_medicare_card_Uploaded medicare card.jpg");
        Storage::assertMissing("{$this->application->file_path}/person_{$person->id}_proof_of_identity_passport_Uploaded passport.jpg");
        Storage::assertMissing("{$this->application->file_path}/person_{$person->id}_proof_of_income_payg_payslip_Uploaded payslip.jpg");
        Storage::assertMissing("{$this->application->file_path}/application_{$this->application->id}_other_documents_other_document_Uploaded other document.jpg");

        Storage::assertDirectoryEmpty($this->application->file_path);
    }

    #[Test]
    public function it_will_not_delete_from_storage_if_document_upload_fails(): void
    {
        $person = $this->application->people->first();

        $this->application->box()->save(
            BoxModel::factory()->make([
                'b2c_folder' => 123,
            ])
        );

        Storage::putFileAs(
            $this->application->file_path,
            UploadedFile::fake()->create('drivers_licence.jpg'),
            "person_{$person->id}_proof_of_identity_drivers_licence_Uploaded drivers licence.jpg",
        );

        $this->mock(Box::class, function (MockInterface $mock) use ($person) {
            $mock->shouldReceive('uploadFromStorage')->with(
                "{$this->application->file_path}/person_{$person->id}_proof_of_identity_drivers_licence_Uploaded drivers licence.jpg",
                123,
                null,
                'Drivers Licence - Jane Smith - Uploaded drivers licence.jpg',
            )->andReturnNull();
        });

        UploadSupportingDocuments::dispatch($this->application);

        Storage::assertExists("{$this->application->file_path}/person_{$person->id}_proof_of_identity_drivers_licence_Uploaded drivers licence.jpg");
    }

    #[Test]
    public function it_uploads_documents_on_flow_completion(): void
    {
        Bus::fake(UploadSupportingDocuments::class);

        $flowStatus = $this->application->flowStatuses()->save(
            FlowStatus::factory()->make([
                'current_step' => 5,
                'highest_step' => 5,
                'completed' => 1,
            ])
        );

        Event::dispatch(new Completed($flowStatus, [
            'eventName' => FlowStatus::completedEvent(),
            'ip' => '127.0.0.1',
        ]));

        Bus::assertDispatched(function (UploadSupportingDocuments $job) {
            return $job->application->is($this->application);
        });
    }
}
