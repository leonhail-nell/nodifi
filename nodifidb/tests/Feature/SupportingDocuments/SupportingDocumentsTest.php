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

        $person = Person::factory()
            ->for(Application::factory()->has(Loan::factory()))
            ->create();

        $documents = new SupportingDocuments($person->application);

    }

    {
    }
}
