<?php

namespace Tests\Feature\SupportingDocuments;

use App\Http\Responses\SupportingDocuments;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

/**
 * @group SupportingDocuments
 */
class SupportingDocumentsTest extends TenantedTestCase
{
    /** @test */
    public function it_omits_bank_statements_when_not_required()
    {
        $person = Person::factory()
            ->for(Application::factory()->has(Loan::factory()))
            ->create();

        $documents = new SupportingDocuments($person->application);

        $this->assertArrayNotHasKey(
            'bank_statements',
            $documents->toResponse(request())->getData(assoc: true)['data']["person_{$person->id}"]['requirements']
        );
    }

    /** @test */
    public function it_omits_proof_of_identity_when_not_required()
    {
        $person = Person::factory()->withoutDriversLicence()->withoutMedicare()->withoutPassport()
            ->for(Application::factory()->has(Loan::factory()))
            ->create();

        $documents = new SupportingDocuments($person->application);

        $this->assertArrayNotHasKey(
            'proof_of_identity',
            $documents->toResponse(request())->getData(assoc: true)['data']["person_{$person->id}"]['requirements']
        );
    }

    /** @test */
    public function it_omits_proof_of_income_when_not_required()
    {
        $person = Person::factory()
            ->for(Application::factory()->has(Loan::factory()))
            ->create();

        $documents = new SupportingDocuments($person->application);

        $this->assertArrayNotHasKey(
            'proof_of_income',
            $documents->toResponse(request())->getData(assoc: true)['data']["person_{$person->id}"]['requirements']
        );
    }

    /** @test */
    public function it_omits_proof_of_property_when_not_required()
    {
        $person = Person::factory()
            ->for(Application::factory()->has(Loan::factory()))
            ->create();

        $documents = new SupportingDocuments($person->application);

        $this->assertArrayNotHasKey(
            'proof_of_property',
            $documents->toResponse(request())->getData(assoc: true)['data']["person_{$person->id}"]['requirements']
        );
    }
}
