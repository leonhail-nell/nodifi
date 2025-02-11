<?php

namespace Tests\Feature;

use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use Database\Seeders\ConnectorTypesSeeder;
use Database\Seeders\Lenders\LenderSeeder;
use Database\Seeders\Tenant\SeedActualLenderField;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

class SetsLoanActualLenderTest extends TenantedTestCase
{
    protected array $seeders = [
        ConnectorTypesSeeder::class,
        LenderSeeder::class,
    ];

    #[Test]
    public function it_correctly_maps_an_assister_application(): void
    {
        $loan = Loan::factory()
            ->for(Application::factory()->targetAssister())
            ->create([
                'actual_lender_quote_algorithm_slug' => 'nod-asset-pepper',
            ]);

        $this->seed(SeedActualLenderField::class);

        $this->assertTrue(
            $loan->fresh()->actual_lender_id === Lender::where('slug', 'pepper')->value('id')
        );
    }

    #[Test]
    public function it_correctly_maps_a_lender_application(): void
    {
        $loan = Loan::factory()
            ->for(Application::factory()->targetLender())
            ->create([
                'selected_lender_quote_algorithm_slug' => 'nod-personal-wisr',
            ]);

        $this->seed(SeedActualLenderField::class);

        $this->assertTrue(
            $loan->fresh()->actual_lender_id === Lender::where('slug', 'wisr')->value('id')
        );
    }

    #[Test]
    public function it_ignores_application_with_no_target(): void
    {
        $loan = Loan::factory()
            ->for(Application::factory()->targetNone())
            ->create([
                'actual_lender_quote_algorithm_slug' => null,
                'selected_lender_quote_algorithm_slug' => null,
            ]);

        $this->assertNull($loan->application->target);

        $this->seed(SeedActualLenderField::class);

        $this->assertNull($loan->fresh()->actual_lender_id);
    }

    #[Test]
    public function it_handles_missing_actual_lender_quote_algorithm_slug(): void
    {
        $loan = Loan::factory()
            ->for(Application::factory()->targetAssister())
            ->create([
                'actual_lender_quote_algorithm_slug' => null,
            ]);

        $this->seed(SeedActualLenderField::class);

        $this->assertNull($loan->fresh()->actual_lender_id);
    }

    #[Test]
    public function it_handles_missing_selected_lender_quote_algorithm_slug(): void
    {
        $loan = Loan::factory()
            ->for(Application::factory()->targetLender())
            ->create([
                'actual_lender_quote_algorithm_slug' => 'nod-asset-testing',
                'selected_lender_quote_algorithm_slug' => null,
            ]);

        $this->seed(SeedActualLenderField::class);

        $this->assertNull($loan->fresh()->actual_lender_id);
    }
}
