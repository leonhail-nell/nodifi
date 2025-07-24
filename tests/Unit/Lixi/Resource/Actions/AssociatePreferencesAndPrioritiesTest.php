<?php

use App\Enums\ConsumerAsset\CustomerPriority;
use App\Models\Application\Application;
use App\Nodifi\Lixi\Actions\AssociatePreferencesAndPriorities;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use App\User;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
)->group('Lixi', 'Lixi-Action');

describe(AssociatePreferencesAndPriorities::class, function () {
    it('maps preferences and priorties when present for bid broker', function () {
        $traveler = LixiTraveler::make()->setApplication(
            /** @var \App\Models\Application\Application */
            $application = Application::factory()
                ->owned(User::factory()->bid()->create())
                ->withLoan()
                ->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/loan-options-app-4qt2vxgb2w7')));

        $this->invokeAction(AssociatePreferencesAndPriorities::class, $traveler);

        expect($application->creditProposalDisclosure)->toBeNull();

        expect($application->bid)
            ->not->toBeNull()
            ->client_lender_preference->toBe('Latitude')
            ->customer_priorities->toMatchArray([
                CustomerPriority::LowestRepayments,
                CustomerPriority::LoanFlexibility,
                CustomerPriority::FastSettlement,
            ]);
    });

    it('maps preferences and priorties when present for b2b broker', function () {
        $traveler = LixiTraveler::make()->setApplication(
            /** @var \App\Models\Application\Application */
            $application = Application::factory()
                ->owned(User::factory()->b2b()->create())
                ->withLoan()
                ->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/loan-options-app-4qt2vxgb2w7')));

        $this->invokeAction(AssociatePreferencesAndPriorities::class, $traveler);

        expect($application->bid)->toBeNull();

        expect($application->creditProposalDisclosure)
            ->not->toBeNull()
            ->client_settlement->toBe('ASAP')
            ->client_lender_preference->toBe('Latitude')
            ->customer_priorities->toMatchArray([
                CustomerPriority::LowestRepayments,
                CustomerPriority::LoanFlexibility,
                CustomerPriority::FastSettlement,
            ]);
    });
});
