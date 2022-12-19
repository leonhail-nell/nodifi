<?php

namespace Tests\Feature\Services;

use App\Traits\AppPDF;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class ApplicationPDFServiceTest extends TenantedTestCase
{
    use AppPDF;

    /** @test */
    public function it_should_only_include_fields_starts_with_living()
    {
        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->state('consumer-individual')->create();

        $appPDFResult = self::getExpenses($application->expenses);

        $this->assertSame([
            [
                [
                    'Type' => 'Living Food And Clothing',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Transport',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Utilities And Rates',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Lifestyle',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living TV And Communications',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Child Care Fees',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Family Maintenance',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Insurance',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Education',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
                [
                    'Type' => 'Living Other Living Expenses',
                    'Owners' => 'Jane Smith',
                    'Amount' => '$100',
                ],
            ],
            '$1,000',
        ], $appPDFResult);
    }
}
