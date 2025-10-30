<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability\Liability;
use App\Models\Application\Application;
use App\Models\Application\Liability as NodifiLiability;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Pepper', 'Lenders-Pepper-Mapping');

it('correctly sets external identifier', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->create();

    $liabilityModel = FinancialObject::empty()
        ->addLiability(NodifiLiability::factory()->carLoan()->create())
        ->attachApplication($application)
        ->attachParty($application->primaryApplicant())
        ->liabilities->first();

    tap(Liability::fromLiability($liabilityModel->refresh()), function (Liability $liability) use ($liabilityModel) {
        $this->assertNotEmpty($liability->liabilityId);
        $this->assertEquals($liabilityModel->external_identifier, $liability->liabilityId);
    });
});
