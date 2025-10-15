<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Models\Application\Application;
use App\Nodifi\Lixi\Actions\AssociateApplicationQuote;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Illuminate\Support\Arr;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InvokesActions::class
)->group('Lixi', 'Lixi-Action');

describe(AssociateApplicationQuote::class, function () {
    it('does not associate application quote without loan details', function () {
        $fixture = $this->fixture('lixi/package/loan-options-app-33lwzu6sxlk');
        Arr::forget($fixture, 'Package.Content.Application.LoanDetails');

        $traveler = LixiTraveler::make()->setApplication(
            /** @var \App\Models\Application\Application */
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(LixiPackage::make($fixture));

        $this->invokeAction(AssociateApplicationQuote::class, $traveler);

        expect($application->applicationQuotes())->count()->toBe(0);
    });

    it('associates application quote with all details when present', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::fixture('salesforce/user/auth'),
        ]);

        $fixture = $this->fixture('lixi/package/loan-options-app-cctj0xq1ofa');

        $traveler = LixiTraveler::make()->setApplication(
            /** @var \App\Models\Application\Application */
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(LixiPackage::make($fixture));

        $this->invokeAction(AssociateApplicationQuote::class, $traveler);

        $quotes = $application->applicationQuotes;

        expect($quotes)
            ->count()->toBe(1)
            ->first()->loanCalculator->not->toBeNull()
            ->first()->loanCalculator->input->toBeInstanceOf(AmortisationFormData::class)
            ->and($quotes->first()->loanCalculator->input)
            ->type->toBe(ProductType::ChattelMortgageSSA)
            ->purchaseAmount->toBe('50000')
            ->cashDeposit->toBe('1000')
            ->tradeInAmount->toBe('1000')
            ->payoutAmount->toBe('1000')
            ->balloon->method->toBe(FinancialMethod::Dollar)
            ->balloon->amount->toBe('2500')
            ->term->toBe('60');
    });

    it('associates application quote with partial details', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::fixture('salesforce/user/auth'),
        ]);

        $fixture = $this->fixture('lixi/package/loan-options-app-33lwzu6sxlk');

        $traveler = LixiTraveler::make()->setApplication(
            /** @var \App\Models\Application\Application */
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(LixiPackage::make($fixture));

        $this->invokeAction(AssociateApplicationQuote::class, $traveler);

        $quotes = $application->applicationQuotes;

        expect($quotes)
            ->count()->toBe(1)
            ->first()->loanCalculator->not->toBeNull()
            ->first()->loanCalculator->input->toBeInstanceOf(AmortisationFormData::class)
            ->and($quotes->first()->loanCalculator->input)
            ->type->toBe(ProductType::ChattelMortgageSSA)
            ->purchaseAmount->toBe('50000')
            ->cashDeposit->toBe('15000')
            ->tradeInAmount->toBe('0.00')
            ->payoutAmount->toBe('0.00')
            ->balloon->method->toBe(FinancialMethod::Dollar)
            ->balloon->amount->toBe('5000')
            ->term->toBe('60');
    });
});
