<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\Enum\ProductType;
use App\Lenders\Integrations\FinanceOne\Requests\Commercial\SubmitApplicationRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Loan as LoanKind;
use App\Nodifi\Enum\Values\ApplicationType;
use Database\Seeders\Tests\FinanceOneConsumerApplicationTestSeeder;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\HasPayloads;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    HasPayloads::class,
    MocksSnowflakes::class,
)->group('Lenders', 'SubmitApplication', 'SubmitApplicationRequests');

beforeEach(function () {
    $this->travelTo('2023-05-20');

    $this->seed(FinanceOneConsumerApplicationTestSeeder::class);

    Storage::fake();
});

afterEach(fn () => $this->travelBack());

it('builds request from sole trader application secured', function () {
    $application = Application::firstWhere('guid', FinanceOneConsumerApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);
    $application->loan->kind_id = LoanKind::soleTrader();
    $application->loan->lender = [
        'financeOne' => [
            'productType' => ProductType::comSSil(),
        ],
    ];
    $application->loan->selected_lender_quote_algorithm_slug = 'api-finance-one';
    $application->loan->save();

    $application->calculation->application_type = ApplicationType::commercialSoleTrader()->value;
    $application->calculation->save();

    financeOneApplicationRequestFromApplication(SubmitApplicationRequest::class, $application, 'fdbe8593-959d-45a8-b686-7578a53ee966');
});
