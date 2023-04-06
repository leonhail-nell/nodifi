<?php

namespace Tests\Feature\SupportingDocuments;

use App\Http\Responses\SupportingDocuments;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TenantedTestCase;

/**
 * @group SupportingDocuments
 */
class SupportingDocumentsTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @dataProvider documentTypeProvider
     */
    public function it_omits_requirement_types_when_not_required(
        string $documentType
    ) {
        $person = Person::factory()->withoutDriversLicence()->withoutMedicare()->withoutPassport()
            ->for(Application::factory()->has(Loan::factory()))
            ->create();

        $documents = new SupportingDocuments($person->application);

        $this->assertArrayNotHasKey(
            $documentType,
            $documents->toResponse(request())->getData(assoc: true)['data']["person_{$person->id}"]['requirements']
        );
    }

    /**
     * @test
     *
     * @dataProvider documentTypeProvider
     */
    public function it_returns_existing_paths_when_present(
        string $documentType
    ) {
        Storage::fake();

        $person = Person::factory()
            ->withDriversLicence()
            ->withMedicare()
            ->withPassport()
            ->withPaygIncome()
            ->has(Asset::factory()->ownerOccupied())
            ->for(Application::factory()->has(Loan::factory()->unsecured()))
            ->create();

        Storage::putFileAs(
            "application/{$person->application->guid}",
            UploadedFile::fake()->create('applicant_Original file.pdf'),
            $uploaded = "person_{$person->id}_{$documentType}_applicant_original_file.pdf"
        );

        $documents = new SupportingDocuments($person->application);

        $this->assertTrue(in_array(
            $uploaded,
            $documents->toResponse(request())->getData(assoc: true)['data']["person_{$person->id}"]['requirements'][$documentType]['paths']
        ));
    }

    public function documentTypeProvider(): array
    {
        return [
            'Bank statements' => ['bank_statements'],
            'Proof of identity' => ['proof_of_identity'],
            'Proof of income' => ['proof_of_income'],
            'Proof of property' => ['proof_of_property'],
        ];
    }
}
