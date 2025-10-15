<?php

declare(strict_types=1);

use App\Box\Jobs\CreateFoldersForApplication;
use App\Enums\Applications\ProductType;
use App\Models\Application\Group;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\TransformLixi;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use App\User;
use Illuminate\Support\Facades\Queue;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Lixi');

describe(TransformLixi::class, function () {
    it('correctly attaches an application quote for an application', function () {
        Queue::fake([
            CreateFoldersForApplication::class,
            SyncTRODataToNodifiCrm::class,
        ]);

        $package = LixiPackage::make(
            $this->fixture('lixi/package/loan-options-pkg-0b0f971b-fd49-4857-ade9-5e23ad620ecf')
        );

        $group = Group::factory()->canOwnApplications()->hasAttached(
            User::factory([
                'email' => 'loan.options@nodifi.test',
            ])->active()
        )->create();

        $application = TransformLixi::make(
            package: $package,
            groupId: $group->id,
            ownerId: $group->users->first()->id,
        )->toNodifi();

        expect($application->applicationQuotes)
            ->toHaveCount(1)
            ->and($application->applicationQuotes->first())
            ->name->toBe('Loan Calculator')
            ->loanCalculator->not->toBeNull()
            ->loanCalculator->isForApplication()->toBeTrue()
            ->loanCalculator->input->type->toBe(ProductType::PersonalLoan)
            ->loanCalculator->input->term->toBe('48')
            ->loanCalculator->input->purchaseAmount->toBe('15000');
    });
});
