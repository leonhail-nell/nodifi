<?php

declare(strict_types=1);

use App\ApplicationForms\CreditPapers\Actions\DuplicateCreditPaper;
use App\Models\Application\Application;
use App\Models\Application\CreditPaper;
use Database\Seeders\Tests\Applications\CommercialLendingSeeder;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function PHPUnit\Framework\assertEquals;
use function PHPUnit\Framework\assertNull;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Date::setTestNow('2020-02-02 00:00:00');

    $this->seed(CommercialLendingSeeder::class);

    $this->application = Application::first();

    $this->user = $this->application->owner;

    $this->action = app(DuplicateCreditPaper::class);
});

describe(DuplicateCreditPaper::class, function () {
    it('duplicates a credit paper', function () {
        $creditPaper = $this->application->creditPapers->first();

        assertDatabaseCount('credit_papers', 1);

        $newCreditPaper = $this->action->__invoke($creditPaper);

        assertDatabaseCount('credit_papers', 2);
        assertDatabaseHas('credit_papers', [
            'id' => $newCreditPaper->id,
            'application_id' => $this->application->id,
        ]);
    });

    it('removes data and updates name when duplicating', function () {
        $this->application->creditPapers()->save(
            $creditPaper = CreditPaper::factory([
                'name' => 'Test Credit Paper',
                'generated_at' => Date::now(),
                'deleted_at' => Date::now(),
                'report_uri' => 'https://example.com',
            ])->withReportData()->make()
        );

        $newCreditPaper = $this->action->__invoke($creditPaper);

        assertEquals('Test Credit Paper (Copy)', $newCreditPaper->name);
        assertNull($newCreditPaper->generated_at);
        assertNull($newCreditPaper->deleted_at);
        assertNull($newCreditPaper->report_uri);
    });
});
